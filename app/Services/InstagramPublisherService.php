<?php

namespace App\Services;

use App\Models\Calendar;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Sleep;
use RuntimeException;
use Throwable;

class InstagramPublisherService
{
    /** Publica la entrada en Instagram. Devuelve null si salió bien, o el mensaje de error. */
    public function publish(Calendar $calendar): ?string
    {
        // Reserva atómica: evita que el cron y el botón publiquen dos veces lo mismo.
        $claimed = Calendar::whereKey($calendar->getKey())
            ->whereNull('ig_media_id')
            ->where('ig_publish_status', '!=', 'processing')
            ->update(['ig_publish_status' => 'processing', 'ig_error_message' => null]);

        if (! $claimed) {
            return 'Esta publicación ya fue enviada o se está publicando.';
        }

        $calendar->refresh();
        // shortcut: si PHP muere a mitad queda en "processing"; revisar Instagram y resetear a mano en la base de datos.
        set_time_limit(420);

        try {
            $config = config('services.instagram');
            if (! $config['ig_user_id'] || ! $config['access_token']) {
                throw new RuntimeException('Faltan INSTAGRAM_IG_USER_ID o INSTAGRAM_ACCESS_TOKEN.');
            }

            $api = Http::baseUrl("https://graph.facebook.com/{$config['graph_version']}")
                ->withToken($config['access_token'])
                ->asForm()
                ->timeout(60);

            $container = $api->post("{$config['ig_user_id']}/media", $this->payload($calendar))->throw()->json('id')
                ?? throw new RuntimeException('Meta no devolvió el contenedor.');
            $calendar->ig_container_id = $container;
            $calendar->save();

            $this->waitForContainer($api, $container);

            $mediaId = $api->post("{$config['ig_user_id']}/media_publish", ['creation_id' => $container])->throw()->json('id')
                ?? throw new RuntimeException('Meta no devolvió el ID de la publicación.');

            $calendar->ig_media_id = $mediaId;
            $calendar->ig_publish_status = 'published';
            $calendar->status = 'publicado';
            $calendar->published_at = now();
            $calendar->save();

            return null;
        } catch (Throwable $e) {
            $message = $e instanceof \Illuminate\Http\Client\RequestException
                ? ($e->response->json('error.error_user_msg') ?? $e->response->json('error.message') ?? $e->getMessage())
                : $e->getMessage();

            Log::error('Instagram: fallo al publicar', ['id_calendar' => $calendar->getKey(), 'error' => $message]);
            $calendar->ig_publish_status = 'failed';
            $calendar->ig_error_message = $message;
            $calendar->save();

            return $message;
        }
    }

    private function payload(Calendar $calendar): array
    {
        $path = trim($calendar->mockup->mockup ?? '');
        if ($path === '' || ! is_file(public_path($path))) {
            throw new RuntimeException('La publicación no tiene archivo multimedia.');
        }

        $base = rtrim(config('app.url'), '/');
        if (! str_starts_with($base, 'https://')) {
            throw new RuntimeException('APP_URL debe ser un dominio público con HTTPS para que Instagram descargue el archivo.');
        }
        $url = $base . '/' . implode('/', array_map('rawurlencode', explode('/', $path)));

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $isVideo = in_array($extension, ['mp4', 'mov']);
        if (! $isVideo && ! in_array($extension, ['jpg', 'jpeg'])) {
            throw new RuntimeException('Instagram solo acepta imágenes JPG (o video MP4/MOV).');
        }

        $media = $calendar->mediaResource;
        $payload = match (true) {
            (bool) $media?->storie => ['media_type' => 'STORIES', $isVideo ? 'video_url' : 'image_url' => $url],
            (bool) $media?->reel && $isVideo => ['media_type' => 'REELS', 'video_url' => $url],
            (bool) $media?->static_post && ! $isVideo => ['image_url' => $url],
            default => throw new RuntimeException('Formato no soportado: Post Estático requiere JPG, Reel requiere video y Carrusel no está disponible.'),
        };

        $payload['caption'] = trim(implode("\n", array_filter([
            $calendar->copyRecord->copy ?? '',
            $calendar->cta->cta_txt ?? '',
        ])));

        return $payload;
    }

    private function waitForContainer($api, string $container): void
    {
        // Hasta 5 minutos (60 x 5 s), lo que Meta recomienda como máximo para videos.
        for ($i = 0; $i < 60; $i++) {
            $status = $api->get($container, ['fields' => 'status_code'])->throw()->json('status_code');

            if ($status === 'FINISHED') {
                return;
            }
            if (in_array($status, ['ERROR', 'EXPIRED'])) {
                throw new RuntimeException("Meta no pudo procesar el archivo ({$status}).");
            }
            Sleep::for(5)->seconds();
        }

        throw new RuntimeException('Meta tardó demasiado en procesar el archivo. Intenta de nuevo.');
    }
}
