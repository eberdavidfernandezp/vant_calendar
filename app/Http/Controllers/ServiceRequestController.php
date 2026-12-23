<?php
namespace App\Http\Controllers;
use App\Mail\{ServiceRequestAdminNotificationMail, ServiceRequestUserConfirmationMail};
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Mail};
use Illuminate\Support\Str;
class ServiceRequestController extends Controller {
    public function store(Request $request) {
        $solicitud = $this->create($request);
        $this->send($solicitud);
        return $this->reply($solicitud);
    }

    public function create(Request $request, bool $paraCobro = false): ServiceRequest {
        $geo = app(\App\Services\GeoPricingService::class);
        $data = $request->validate([
            'payment_method' => ['required', \Illuminate\Validation\Rule::in(array_keys($geo->methods()))],
            'client_type' => 'required|in:persona,empresa',
            'plan_selected' => 'required|in:START,PRO,PREMIUM',
            'full_name' => 'required|string|min:3|max:80',
            'email' => 'required|email|max:120',
            'country_code' => 'required|in:+58,+598,+57,+54,+56,+51,+593,+52,+507,+1,+34',
            'phone_number' => ['required', 'regex:/^[0-9 ]{7,16}$/'],
            'company_name' => 'exclude_unless:client_type,empresa|required|string|min:2|max:100',
            'company_tax_id' => 'exclude_unless:client_type,empresa|nullable|string|max:25',
            'project_goal' => 'required|string|min:15|max:400',
        ]);
        $data['phone'] = $data['country_code'].' '.ltrim(str_replace(' ', '', $data['phone_number']), '0');
        unset($data['country_code'], $data['phone_number']);
        $data['plan_price_usd'] = config("vant_plans.{$data['plan_selected']}.current_usd");

        $metodo = $data['payment_method'];
        // La moneda de la pasarela solo aplica al cobrar; una solicitud guarda la moneda que vio el cliente.
        $moneda = $paraCobro ? ($metodo === 'mercadopago' ? 'UYU' : 'USD') : $geo->region()['cur'];
        $tasa = $geo->rate($moneda);
        if (!$tasa) throw \Illuminate\Validation\ValidationException::withMessages(['payment_method' => 'No hay tasa oficial disponible; elige otro método.']);
        $monto = round($data['plan_price_usd'] * $tasa);
        $data += ['payment_gateway' => $metodo, 'detected_country' => $geo->country(), 'currency' => $moneda, 'subtotal_amount' => $monto, 'total_amount' => $monto];

        return DB::transaction(function () use ($data) {
            $s = ServiceRequest::create($data + ['reference_code' => Str::random(20), 'email_payload_snapshot' => $data]);
            $s->update(['reference_code' => sprintf('VANT-REQ-%04d', $s->id)]);
            return $s;
        });
    }

    public function paid(ServiceRequest $s, string $transaccion): void {
        $nuevo = ServiceRequest::whereKey($s->id)->where('payment_status', '!=', 'pagado')->update(['payment_status' => 'pagado', 'gateway_transaction_id' => $transaccion]);
        if ($nuevo) $this->send($s->refresh());
    }

    public function send(ServiceRequest $solicitud): void {

        $envios = [
            'user_email_sent' => [$solicitud->email, new ServiceRequestUserConfirmationMail($solicitud)],
            'admin_email_sent' => [config('mail.vant_admin_email'), new ServiceRequestAdminNotificationMail($solicitud)],
        ];
        foreach ($envios as $campo => [$destino, $correo]) {
            try {
                Mail::to($destino)->send($correo);
                $solicitud->update([$campo => true]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

    }

    private function reply(ServiceRequest $solicitud) {
        return response()->json([
            'status' => 'success',
            'reference_code' => $solicitud->reference_code,
            'message' => $solicitud->user_email_sent
                ? 'Tu solicitud fue enviada exitosamente. Hemos enviado una confirmación a tu correo y en breve te responderemos.'
                : 'Registramos tu solicitud, pero no pudimos enviar el correo de confirmación. Guarda tu código de referencia.',
        ]);
    }
}
