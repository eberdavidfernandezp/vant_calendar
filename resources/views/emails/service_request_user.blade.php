@include('emails.quote_autoresponse', [
    'clientName' => $solicitud->full_name,
    'planName' => 'PLAN '.$solicitud->plan_selected.' · Ref. '.$solicitud->reference_code,
    'paymentMethod' => (['paypal' => 'PayPal / Tarjeta', 'mercadopago' => 'Mercado Pago', 'binance' => 'Binance Pay', 'pagomovil' => 'PagoMóvil', 'efectivo' => 'Efectivo'][$solicitud->payment_method] ?? $solicitud->payment_method).' (no se ha realizado ningún cobro)',
    'messageText' => $solicitud->project_goal,
    'recipientEmail' => $solicitud->email,
])
