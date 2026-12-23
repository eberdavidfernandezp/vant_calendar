<?php
namespace App\Http\Controllers;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class MercadoPagoController extends Controller {
    private function api() {
        return Http::withToken(config('services.mp.token'))->baseUrl('https://api.mercadopago.com')->timeout(10)->throw();
    }
    public function create(Request $request, ServiceRequestController $solicitudes) {
        abort_unless(config('services.mp.token'), 503);
        $request->merge(['payment_method' => 'mercadopago']);
        $s = $solicitudes->create($request, true);
        $back = route('vant.home', ['plan' => $s->plan_selected]).'#plans';
        $pref = $this->api()->post('/checkout/preferences', [
            'items' => [['title' => "VANT PLAN {$s->plan_selected}", 'quantity' => 1, 'currency_id' => $s->currency, 'unit_price' => (float) $s->total_amount]],
            'external_reference' => $s->reference_code,
            'back_urls' => ['success' => route('mp.success'), 'failure' => $back, 'pending' => $back],
            'notification_url' => route('mp.webhook'),
        ])->json();
        $s->update(['gateway_transaction_id' => $pref['id']]);
        return response()->json(['checkout_url' => $pref['init_point']]);
    }
    public function success() { return redirect()->route('vant.home')->with('pago_ok', 'Mercado Pago'); }
    public function failure() { return redirect(route('vant.home').'#plans'); }
    public function webhook(Request $request, ServiceRequestController $solicitudes) {
        $id = (string) ($request->query('data_id') ?: $request->input('data.id'));
        preg_match('/ts=(\d+).*v1=([a-f0-9]+)/', (string) $request->header('x-signature'), $m);
        $firma = hash_hmac('sha256', 'id:'.strtolower($id).';request-id:'.$request->header('x-request-id').';ts:'.($m[1] ?? '').';', (string) config('services.mp.secret'));
        abort_unless($m && ctype_digit($id) && config('services.mp.secret') && hash_equals($firma, $m[2]), 401);
        $p = $this->api()->get("/v1/payments/$id")->json();
        $s = ServiceRequest::where('reference_code', $p['external_reference'] ?? '')->where('payment_gateway', 'mercadopago')->first();
        if ($s && $p['status'] === 'approved' && $p['currency_id'] === $s->currency && $p['transaction_amount'] >= $s->total_amount) {
            $solicitudes->paid($s, $id);
        }
        return response('ok');
    }
}
