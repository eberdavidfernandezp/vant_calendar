<?php

namespace App\Services;

use App\Models\Calendar;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Sleep;
use RuntimeException;
use Throwable;

class InstagramPublisherService
{
    private const TMP_DIR = 'uploads/mockups/tmp_ig';
    private const CHILDREN = 'children:';

    private int $polls;

    /** Zona en la que se leen la fecha y hora del calendario: la del reloj del servidor. */
    public static function timezone(): string
    {
        // app.timezone fuerza PHP a UTC, así que se le pregunta al sistema operativo (devuelve p. ej. "-04:00").
        return config('services.instagram.timezone') ?: (trim((string) shell_exec(PHP_OS_FAMILY === 'Windows'
            ? 'powershell -NoProfile -Command "Get-Date -Format zzz"'
            : 'date +%:z')) ?: 'UTC');
    }

    /**
     * Publica la entrada en Instagram, o continúa una que Meta seguía procesando.
     * Devuelve el mensaje de error, o null. Con null, ig_publish_status queda en "published" o "processing".
     */
    public function publish(Calendar $calendar): ?string
    {
        // Evita que el cron y el botón publiquen dos veces lo mismo. Caduca solo si PHP muere.
        $lock = Cache::lock("ig-publish-{$calendar->getKey()}", 600);
        if (! $lock->get()) {
            return 'Esta publicación ya se está procesando.';
        }

        set_time_limit(420);

        try {
            $calendar->refresh();
            if ($calendar->ig_media_id || $calendar->ig_publish_status === 'published') {
                return 'Esta publicación ya fue enviada.';
            }

            if ($calendar->ig_publish_status !== 'processing') {
                $calendar->ig_container_id = null;
                $calendar->ig_publish_status = 'processing';
                $calendar->ig_error_message = null;
                $calendar->save();
            }

            return $this->advance($calendar);
        } finally {
            $lock->release();
        }
    }

    private function advance(Calendar $calendar): ?string
    {
        try {
            $config = config('services.instagram');
            if (! $config['ig_user_id'] || ! $config['access_token']) {
                throw new RuntimeException('Faltan INSTAGRAM_IG_USER_ID o INSTAGRAM_ACCESS_TOKEN.');
            }

            $api = Http::baseUrl("https://graph.facebook.com/{$config['graph_version']}")
                ->withToken($config['access_token'])
                ->asForm()
                ->timeout(120);
            $user = $config['ig_user_id'];
            $this->polls = 15; // presupuesto total de consultas (cada 4 s) por ejecución

            if (! $calendar->ig_container_id) {
                $this->createContainers($api, $user, $calendar);
            }

            if (str_starts_with($calendar->ig_container_id, self::CHILDREN)) {
                $children = substr($calendar->ig_container_id, strlen(self::CHILDREN));
                foreach (explode(',', $children) as $child) {
                    if (! $this->ready($api, $child)) {
                        return null;
                    }
                }
                $calendar->ig_container_id = $this->create($api, $user, [
                    'media_type' => 'CAROUSEL',
                    'children' => $children,
                    'caption' => $this->caption($calendar),
                ]);
                $calendar->save();
            }

            $ready = $this->ready($api, $calendar->ig_container_id);
            if ($ready === false) {
                return null;
            }

            // "PUBLISHED": se publicó antes y la respuesta se perdió; no repetir.
            if ($ready !== 'PUBLISHED') {
                $calendar->ig_media_id = $api->post("{$user}/media_publish", ['creation_id' => $calendar->ig_container_id])->throw()->json('id')
                    ?? throw new RuntimeException('Meta no devolvió el ID de la publicación.');
            }

            $calendar->ig_publish_status = 'published';
            $calendar->status = 'publicado';
            $calendar->published_at = now();
            $calendar->save();
            $this->cleanTemp($calendar);

            return null;
        } catch (ConnectionException $e) {
            // Con contenedor ya creado, el cron verifica su estado y continúa.
            if ($calendar->ig_container_id) {
                Log::warning('Instagram: sin respuesta de Meta, se reintentará', ['id_calendar' => $calendar->getKey(), 'error' => $e->getMessage()]);

                return null;
            }

            return $this->fail($calendar, 'No se pudo conectar con Meta.');
        } catch (RequestException $e) {
            return $this->fail($calendar, $e->response->json('error.error_user_msg') ?? $e->response->json('error.message') ?? $e->getMessage());
        } catch (Throwable $e) {
            return $this->fail($calendar, $e->getMessage());
        }
    }

    private function fail(Calendar $calendar, string $message): string
    {
        Log::error('Instagram: fallo al publicar', ['id_calendar' => $calendar->getKey(), 'error' => $message]);
        $calendar->ig_publish_status = 'failed';
        $calendar->ig_error_message = $message;
        $calendar->save();
        $this->cleanTemp($calendar);

        return $message;
    }

    private function createContainers(PendingRequest $api, string $user, Calendar $calendar): void
    {
        $media = $calendar->mediaResource;

        if ($media?->carrusel) {
            $paths = $calendar->mockup?->mediaItems->pluck('file_path') ?? collect();
            if ($paths->count() < 2 || $paths->count() > 10) {
                throw new RuntimeException('Un carrusel necesita entre 2 y 10 archivos. Edita la publicación y selecciónalos todos.');
            }

            $children = [];
            foreach ($paths->values() as $index => $path) {
                [$url, $isVideo] = $this->publicUrl($calendar, $path, $index);
                $children[] = $this->create($api, $user, ['is_carousel_item' => 'true'] + ($isVideo
                    ? ['media_type' => 'VIDEO', 'video_url' => $url]
                    : ['image_url' => $url]));
            }
            $calendar->ig_container_id = self::CHILDREN . implode(',', $children);
        } else {
            [$url, $isVideo] = $this->publicUrl($calendar, trim($calendar->mockup->mockup ?? ''), 0);
            $calendar->ig_container_id = $this->create($api, $user, match (true) {
                (bool) $media?->storie => ['media_type' => 'STORIES', $isVideo ? 'video_url' : 'image_url' => $url],
                (bool) $media?->reel && $isVideo => ['media_type' => 'REELS', 'video_url' => $url],
                (bool) $media?->static_post && ! $isVideo => ['image_url' => $url],
                default => throw new RuntimeException('Formato no soportado: Post Estático requiere imagen y Reel requiere video.'),
            } + ['caption' => $this->caption($calendar)]);
        }

        $calendar->save();
    }

    private function create(PendingRequest $api, string $user, array $payload): string
    {
        return $api->post("{$user}/media", $payload)->throw()->json('id')
            ?? throw new RuntimeException('Meta no devolvió el contenedor.');
    }

    /** true = listo, false = sigue procesando, 'PUBLISHED' = ya publicado. */
    private function ready(PendingRequest $api, string $container): bool|string
    {
        while ($this->polls-- > 0) {
            $response = $api->get($container, ['fields' => 'status_code,status'])->throw();
            $status = $response->json('status_code');

            if ($status === 'FINISHED') {
                return true;
            }
            if ($status === 'PUBLISHED') {
                return $status;
            }
            if (in_array($status, ['ERROR', 'EXPIRED'])) {
                throw new RuntimeException(trim("Meta no pudo procesar el archivo ({$status}). " . $response->json('status')));
            }
            if ($this->polls > 0) {
                Sleep::for(4)->seconds();
            }
        }

        return false;
    }

    private function caption(Calendar $calendar): string
    {
        return trim(implode("\n", array_filter([
            $calendar->copyRecord->copy ?? '',
            $calendar->cta->cta_txt ?? '',
        ])));
    }

    /** @return array{0: string, 1: bool} URL pública HTTPS y si es video. */
    private function publicUrl(Calendar $calendar, string $path, int $index): array
    {
        if ($path === '' || ! is_file(public_path($path))) {
            throw new RuntimeException('La publicación no tiene archivo multimedia.');
        }

        $base = rtrim(config('app.url'), '/');
        if (! str_starts_with($base, 'https://')) {
            throw new RuntimeException('APP_URL debe ser un dominio público con HTTPS para que Instagram descargue el archivo.');
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $isVideo = in_array($extension, ['mp4', 'mov']);
        if ($isVideo) {
            $path = $this->faststart($calendar, $path, $index);
        }
        if (! $isVideo && (@getimagesize(public_path($path))['mime'] ?? null) === 'image/png') {
            $path = $this->pngToJpg($calendar, $path, $index);
        } elseif (! $isVideo && ! in_array($extension, ['jpg', 'jpeg'])) {
            throw new RuntimeException('Instagram solo acepta imágenes JPG/PNG o video MP4/MOV.');
        }

        return [$base . '/' . implode('/', array_map('rawurlencode', explode('/', $path))), $isVideo];
    }

    /**
     * Meta exige el índice (átomo "moov") antes de los datos; muchos teléfonos y editores lo dejan al final.
     * Devuelve la ruta original, o una copia temporal reordenada (sin recodificar).
     */
    private function faststart(Calendar $calendar, string $path, int $index): string
    {
        $in = fopen(public_path($path), 'rb');
        $size = filesize(public_path($path));
        $atoms = [];
        for ($at = 0; $at + 8 <= $size; $at += $length) {
            fseek($in, $at);
            $header = fread($in, 16);
            $length = unpack('N', $header)[1];
            if ($length === 1 && strlen($header) === 16) {
                $length = unpack('J', $header, 8)[1];
            } elseif ($length === 0) {
                $length = $size - $at;
            }
            if ($length < 8 || $at + $length > $size) {
                return $path; // no es un MP4/MOV legible: que Meta lo juzgue
            }
            $atoms[substr($header, 4, 4)] ??= [$at, $length];
        }

        [$mdat] = $atoms['mdat'] ?? [null];
        [$moovAt, $moovLength] = $atoms['moov'] ?? [null, null];
        if ($mdat === null || $moovAt === null || $moovAt < $mdat) {
            return $path;
        }

        fseek($in, $moovAt);
        $moov = fread($in, $moovLength);
        $this->shiftChunkOffsets($moov, 8, strlen($moov), $mdat, $moovAt);

        $this->makeTmpDir();
        $target = self::TMP_DIR . "/{$calendar->getKey()}_{$index}_" . time() . '.' . pathinfo($path, PATHINFO_EXTENSION);
        $out = fopen(public_path($target), 'wb');
        rewind($in);
        $written = stream_copy_to_stream($in, $out, $mdat)
            + fwrite($out, $moov)
            + stream_copy_to_stream($in, $out, $moovAt - $mdat, $mdat);
        if ($moovAt + $moovLength < $size) {
            $written += stream_copy_to_stream($in, $out, null, $moovAt + $moovLength);
        }
        fclose($out);
        fclose($in);
        if ($written !== $size) {
            throw new RuntimeException('No se pudo preparar el video (¿disco lleno?).');
        }

        return $target;
    }

    /** Al mover "moov" delante, las posiciones de los datos (stco/co64) se corren su mismo tamaño. */
    private function shiftChunkOffsets(string &$moov, int $from, int $to, int $min, int $max): void
    {
        for ($at = $from; $at + 8 <= $to; $at += $length) {
            $length = unpack('N', $moov, $at)[1];
            $type = substr($moov, $at + 4, 4);
            if ($length < 8 || $at + $length > $to) {
                return;
            }
            if (in_array($type, ['trak', 'mdia', 'minf', 'stbl'])) {
                $this->shiftChunkOffsets($moov, $at + 8, $at + $length, $min, $max);
            } elseif ($type === 'stco' || $type === 'co64') {
                [$format, $width] = $type === 'stco' ? ['N', 4] : ['J', 8];
                $count = unpack('N', $moov, $at + 12)[1];
                for ($i = 0, $p = $at + 16; $i < $count && $p + $width <= $at + $length; $i++, $p += $width) {
                    $offset = unpack($format, $moov, $p)[1];
                    if ($offset >= $min && $offset < $max) {
                        $moov = substr_replace($moov, pack($format, $offset + strlen($moov)), $p, $width);
                    }
                }
            }
        }
    }

    private function makeTmpDir(): void
    {
        $dir = public_path(self::TMP_DIR);
        if (! is_dir($dir) && ! mkdir($dir, 0775, true) && ! is_dir($dir)) {
            throw new RuntimeException('No se pudo crear la carpeta temporal de archivos.');
        }
    }

    private function pngToJpg(Calendar $calendar, string $path, int $index): string
    {
        if (! function_exists('imagecreatefrompng')) {
            throw new RuntimeException('El servidor no tiene la extensión GD de PHP, necesaria para publicar PNG.');
        }

        [$width, $height] = getimagesize(public_path($path));
        // Más grande agota la memoria de PHP (error fatal que no se puede capturar).
        if ($width * $height > 20_000_000) {
            throw new RuntimeException('El PNG es demasiado grande (máximo 20 megapíxeles).');
        }

        $this->makeTmpDir();

        $source = imagecreatefrompng(public_path($path)) ?: throw new RuntimeException('El PNG está dañado.');
        $canvas = imagecreatetruecolor($width, $height);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $source, 0, 0, 0, 0, $width, $height);

        $target = self::TMP_DIR . "/{$calendar->getKey()}_{$index}_" . time() . '.jpg';
        if (! imagejpeg($canvas, public_path($target), 90)) {
            throw new RuntimeException('No se pudo convertir el PNG a JPG.');
        }

        return $target;
    }

    private function cleanTemp(Calendar $calendar): void
    {
        foreach (glob(public_path(self::TMP_DIR . "/{$calendar->getKey()}_*")) ?: [] as $file) {
            @unlink($file);
        }
    }
}
