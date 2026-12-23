<div style="background:#1C1C1E;color:#F0F1F2;padding:32px;font-family:Arial,sans-serif;border:4px solid #5A738E">
<h1>VANT | VENEZUELA</h1>
<p>Hola {{ $solicitud->full_name }}, recibimos tu solicitud del <b>PLAN {{ $solicitud->plan_selected }}</b>.</p>
<p>Método de pago preferido: <b>{{ ['paypal' => 'PayPal / Tarjeta', 'mercadopago' => 'Mercado Pago', 'binance' => 'Binance Pay', 'pagomovil' => 'PagoMóvil', 'efectivo' => 'Efectivo'][$solicitud->payment_method] ?? $solicitud->payment_method }}</b>. No se ha realizado ningún cobro; te enviaremos el enlace o los datos de pago al confirmar.</p>
<p>Referencia: <b>{{ $solicitud->reference_code }}</b>. Te responderemos en breve.</p>
</div>
