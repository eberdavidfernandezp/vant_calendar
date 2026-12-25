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
        // Compatibilidad con formularios que todavía envían 'rif' o 'company_tax_id'.
        if (!$request->filled('tax_id')) $request->merge(['tax_id' => $request->input('rif', $request->input('company_tax_id'))]);
        $paises = config('countries');
        $data = $request->validate([
            'payment_method' => ['required', \Illuminate\Validation\Rule::in(array_keys($geo->methods()))],
            'client_type' => 'required|in:persona,empresa',
            'plan_selected' => 'required|in:START,PRO,PREMIUM',
            'full_name' => 'required|string|min:3|max:80',
            'email' => 'required|email|max:120',
            'country_code' => 'nullable|string|max:5',
            'phone_dial_code' => ['required', \Illuminate\Validation\Rule::in(array_column($paises, 'dial'))],
            'phone_number' => ['required', 'regex:/^[0-9 ]{7,16}$/'],
            'company_name' => 'exclude_unless:client_type,empresa|required|string|min:2|max:100',
            'tax_id_type' => ['exclude_unless:client_type,empresa', 'nullable', \Illuminate\Validation\Rule::in(array_column($paises, 'tax'))],
            'tax_id' => 'exclude_unless:client_type,empresa|nullable|string|max:60',
            'project_goal' => 'required|string|min:15|max:400',
        ]);
        $data['phone'] = $data['phone_dial_code'].' '.ltrim(str_replace(' ', '', $data['phone_number']), '0');
        if ($data['client_type'] === 'empresa') {
            $data['company_tax_id'] = $data['tax_id'] ?? null;
            $data['tax_id_type'] ??= $paises[$data['country_code'] ?? '']['tax'] ?? $paises['INTL']['tax'];
        }
        unset($data['country_code'], $data['phone_dial_code'], $data['phone_number'], $data['tax_id']);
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
