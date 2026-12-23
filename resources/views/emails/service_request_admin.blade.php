<div style="background:#1C1C1E;color:#F0F1F2;padding:32px;font-family:Arial,sans-serif;border:4px solid #5A738E">
<h2>{{ $solicitud->reference_code }} · PLAN {{ $solicitud->plan_selected }} · \${{ $solicitud->plan_price_usd }}</h2>
@foreach (['client_type'=>'Tipo','full_name'=>'Contacto','email'=>'Correo','phone'=>'WhatsApp','company_name'=>'Empresa','company_tax_id'=>'RIF','project_goal'=>'Objetivo','detected_country'=>'País','currency'=>'Moneda','total_amount'=>'Total','payment_method'=>'Método de pago','payment_status'=>'Estado del pago'] as $k => $l)
@if ($solicitud->$k)<p><b>{{ $l }}:</b> {{ $solicitud->$k }}</p>@endif
@endforeach
</div>
