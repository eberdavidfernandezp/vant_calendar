<?php

namespace App\Console\Commands;

use App\Models\Calendar;
use App\Models\User;
use App\Services\InstagramPublisherService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Gate;

class PublishScheduledInstagramPosts extends Command
{
    protected $signature = 'vant:publish-instagram';
    protected $description = 'Publica en Instagram las entradas de VANT Calendar cuya fecha y hora ya se cumplieron';

    public function handle(InstagramPublisherService $instagram): int
    {
        $live = filter_var(config('services.instagram.auto_publish'), FILTER_VALIDATE_BOOLEAN);
        $timezone = config('services.instagram.timezone');
        $now = Carbon::now($timezone);

        // Solo cuentas admin: la cuenta de Instagram es una sola y es la oficial.
        $adminIds = User::all()->filter(fn ($user) => Gate::forUser($user)->allows('manage-portfolio'))->modelKeys();

        $due = Calendar::with(['date', 'socialMedia', 'mediaResource', 'copyRecord', 'cta', 'mockup'])
            ->whereIn('user_id', $adminIds)
            ->where('status', 'en_proceso')
            ->whereIn('ig_publish_status', ['none', 'scheduled'])
            ->whereHas('socialMedia', fn ($q) => $q->where('instagram', 'Instagram'))
            ->get()
            ->filter(function (Calendar $calendar) use ($timezone, $now) {
                $d = $calendar->date;
                if (! $d) {
                    return false;
                }
                $at = Carbon::parse(sprintf('%04d-%02d-%02d %s', $d->year, $d->month, $d->day, $d->hour), $timezone);

                // Nada con más de 24 h de atraso, para no publicar de golpe entradas viejas al activar.
                return $at->lte($now) && $at->gte($now->copy()->subDay());
            });

        foreach ($due as $calendar) {
            if (! $live) {
                $this->info("[dry-run] Se publicaría la entrada #{$calendar->getKey()}");
                continue;
            }

            $error = $instagram->publish($calendar);
            $error
                ? $this->error("Entrada #{$calendar->getKey()}: {$error}")
                : $this->info("Entrada #{$calendar->getKey()} publicada.");
        }

        return self::SUCCESS;
    }
}
