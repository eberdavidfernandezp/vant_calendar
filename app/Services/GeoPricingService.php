<?php
namespace App\Services;
use Illuminate\Support\Facades\{Cache, Http};
class GeoPricingService {
    public function country(): string {
        $code = $this->isoCode();
        return isset(config('pricing.regions')[$code]) ? $code : 'INTL';
    }
    /** ISO-2 detectado, aunque el país no tenga región de precios propia (ej. PA, ES). */
    public function isoCode(): string {
        $code = request()->header('CF-IPCountry');
        if (!$code || in_array($code, ['XX', 'T1'])) {
            $ip = request()->ip();
            $publica = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
            // Localhost y redes privadas: región global en USD, configurable.
            $code = $publica ? ($this->fromIp($ip) ?? 'VE') : config('pricing.default_country');
        }
        return $code;
    }
    private function fromIp(string $ip): ?string {
        return $this->remember("geo:$ip", 86400, fn () => Http::timeout(2)->get("http://ip-api.com/json/$ip", ['fields' => 'status,countryCode'])->throw()->json('countryCode'));
    }
    private function remember(string $key, int $ttl, \Closure $fn): mixed {
        if (($v = Cache::get($key)) !== null) return $v;
        try { $v = $fn(); } catch (\Throwable $e) { report($e); return null; }
        if ($v !== null) Cache::put($key, $v, $ttl);
        return $v;
    }
    public function rate(string $currency): ?float {
        return app(ExchangeRateService::class)->rate($currency);
    }
    /** Región actual; si no hay tasa de cambio, cae a USD. */
    public function region(): array {
        $r = config('pricing.regions')[$code = $this->country()];
        if ($this->rate($r['cur']) === null) $r = ['cur' => 'USD', 'sym' => '$'] + $r;
        return ['code' => $code] + $r;
    }
    public function amount(int $usd): int {
        $rate = $this->rate($this->region()['cur']);
        $v = $usd * $rate;
        return (int) ($rate > 1000 ? round($v, -3) : round($v));
    }
    public function format(int $usd): string {
        return $this->region()['sym'].number_format($this->amount($usd), 0, ',', '.');
    }
    public function data(): array {
        $r = $this->region();
        $planes = [];
        foreach (config('vant_plans') as $id => $p) {
            $planes[$id] = ['before' => $this->format($p['compare_usd']), 'now' => $this->format($p['current_usd']), 'raw_now' => (float) $this->amount($p['current_usd'])];
        }
        return ['country_code' => $r['code'], 'country_name' => $r['name'], 'currency' => $r['cur'], 'symbol' => $r['sym'],
            'exchange_rate' => (float) $this->rate($r['cur']), 'exchange_rate_source' => ExchangeRateService::SOURCES[$r['cur']] ?? null,
            'tax_note' => $r['tax'], 'payment_methods' => array_keys($this->methods()), 'formatted_plans' => $planes];
    }
    public function methods(): array {
        $todos = ['mercadopago' => ['Mercado Pago', 'Tarjeta, cobrado en pesos uruguayos.'], 'paypal' => ['PayPal / Tarjeta', 'Cobrado en USD.'],
            'binance' => ['Binance Pay (USDT)', 'Transferencia en USDT.'], 'pagomovil' => ['PagoMóvil (Bs.)', 'A tasa BCV del día.'], 'efectivo' => ['Efectivo (Divisas)', 'Bajo cita en Mérida.']];
        return array_intersect_key($todos, array_flip($this->region()['gateways']));
    }
}
