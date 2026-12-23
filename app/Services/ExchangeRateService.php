<?php
namespace App\Services;
use Illuminate\Support\Facades\{Cache, Http};
/** Unidades de moneda local por 1 USD, desde fuentes oficiales. */
class ExchangeRateService {
    public const SOURCES = ['UYU' => 'Banco Central del Uruguay', 'COP' => 'TRM, datos.gov.co', 'ARS' => 'BCRA', 'PEN' => 'BCRP', 'CLP' => 'CMF Chile'];
    public function rate(string $cur): ?float {
        if ($cur === 'USD') return 1;
        if (!isset(self::SOURCES[$cur])) return null;
        if ($v = Cache::get("fx:$cur")) return $v;
        if (!Cache::has("fx:fail:$cur")) {
            try {
                $v = (float) $this->fetch($cur);
                if ($v <= 0) throw new \RuntimeException("Tasa inválida $cur");
                Cache::put("fx:$cur", $v, now()->addHours(6));
                Cache::put("fx:last:$cur", $v, now()->addDays(4));
                return $v;
            } catch (\Throwable $e) {
                report($e);
                Cache::put("fx:fail:$cur", true, 300);
            }
        }
        return Cache::get("fx:last:$cur");
    }
    private function fetch(string $cur): mixed {
        $http = Http::timeout(5);
        return match ($cur) {
            'COP' => $http->get('https://www.datos.gov.co/resource/32sa-8pi3.json', ['$order' => 'vigenciadesde DESC', '$limit' => 1])->throw()->json('0.valor'),
            'ARS' => $http->get('https://api.bcra.gob.ar/estadisticascambiarias/v1.0/Cotizaciones/USD', ['limit' => 10])->throw()->json('results.0.detalle.0.tipoCotizacion'),
            'PEN' => collect($http->get('https://estadisticas.bcrp.gob.pe/estadisticas/series/api/PD04640PD/json')->throw()->json('periods'))->last()['values'][0] ?? null,
            'CLP' => str_replace(['.', ','], ['', '.'], $http->get('https://api.cmfchile.cl/api-sbifv3/recursos_api/dolar', ['apikey' => config('pricing.cmf_key'), 'formato' => 'json'])->throw()->json('Dolares.0.Valor')),
            'UYU' => $this->bcu(),
        };
    }
    private function bcu(): ?string {
        $desde = now()->subDays(10)->toDateString();
        $hasta = now()->toDateString();
        $xml = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:cot="Cotiza"><soapenv:Body><cot:wsbcucotizaciones.Execute><cot:Entrada>'
            ."<cot:Moneda><cot:item>2225</cot:item></cot:Moneda><cot:FechaDesde>$desde</cot:FechaDesde><cot:FechaHasta>$hasta</cot:FechaHasta><cot:Grupo>0</cot:Grupo>"
            .'</cot:Entrada></cot:wsbcucotizaciones.Execute></soapenv:Body></soapenv:Envelope>';
        $body = Http::timeout(8)->withHeaders(['SOAPAction' => 'Cotizaaction/AWSBCUCOTIZACIONES.Execute'])->withBody($xml, 'text/xml; charset=utf-8')
            ->post('https://cotizaciones.bcu.gub.uy/wscotizaciones/servlet/awsbcucotizaciones')->throw()->body();
        preg_match_all('/<TCV>([\d.]+)<\/TCV>/', $body, $m);
        return $m[1] ? end($m[1]) : null;
    }
}
