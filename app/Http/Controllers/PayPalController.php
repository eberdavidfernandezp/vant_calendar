<?php
namespace App\Http\Controllers;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class PayPalController extends Controller {
    private function api() {
        $base = config('services.paypal.mode') === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
        $token = Http::asForm()->withBasicAuth(config('services.paypal.id'), config('services.paypal.secret'))
            ->post("$base/v1/oauth2/token", ['grant_type' => 'client_credentials'])->throw()->json('access_token');
        return Http::withToken($token)->baseUrl($base)->timeout(15)->throw();
    }
    public function create(Request $request, ServiceRequestController $solicitudes) {
        abort_unless(config('services.paypal.id'), 503);
        $request->merge(['payment_method' => 'paypal']);
        $s = $solicitudes->create($request, true);
        $order = $this->api()->post('/v2/checkout/orders', [
            'intent' => 'CAPTURE',
            'purchase_units' => [['reference_id' => $s->reference_code, 'amount' => ['currency_code' => 'USD', 'value' => number_format($s->total_amount, 2, '.', '')]]],
            'application_context' => ['return_url' => route('paypal.capture'), 'cancel_url' => route('paypal.cancel', ['plan' => $s->plan_selected])],
        ])->json();
        $s->update(['gateway_transaction_id' => $order['id']]);
        return response()->json(['checkout_url' => collect($order['links'])->firstWhere('rel', 'approve')['href']]);
    }
    public function capture(Request $request, ServiceRequestController $solicitudes) {
        $s = ServiceRequest::where('payment_gateway', 'paypal')->where('gateway_transaction_id', (string) $request->query('token'))->firstOrFail();
        if ($s->payment_status !== 'pagado') {
            $r = $this->api()->withBody('{}', 'application/json')->post("/v2/checkout/orders/{$s->gateway_transaction_id}/capture")->json();
            if (($r['purchase_units'][0]['payments']['captures'][0]['status'] ?? '') !== 'COMPLETED') return redirect(route('vant.home').'#plans');
            $solicitudes->paid($s, $s->gateway_transaction_id);
        }
        return redirect()->route('vant.home')->with('pago_ok', 'PayPal');
    }
    public function cancel(Request $request) { return redirect(route('vant.home', ['plan' => $request->query('plan')]).'#plans'); }
}
