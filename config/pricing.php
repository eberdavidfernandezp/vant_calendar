<?php
$r = fn ($name, $flag, $cur, $sym, $tax, $gateways = ['mercadopago', 'paypal', 'binance']) => compact('name', 'flag', 'cur', 'sym', 'tax', 'gateways') + ['note' => ''];
return [
    'cmf_key' => env('CMF_API_KEY'),
    'default_country' => env('VANT_DEFAULT_COUNTRY', 'INTL'),
    'regions' => [
        'MX' => $r('México', '🇲🇽', 'USD', '$', 'IVA'),
        'VE' => $r('Venezuela', '🇻🇪', 'USD', '$', 'IVA 16% / IGTF 3% según aplique', ['binance', 'pagomovil', 'efectivo']),
        'UY' => $r('Uruguay', '🇺🇾', 'UYU', '$U', 'IVA 22%'),
        'CO' => $r('Colombia', '🇨🇴', 'COP', '$', 'IVA'),
        'AR' => $r('Argentina', '🇦🇷', 'ARS', '$', 'IVA y percepciones'),
        'CL' => $r('Chile', '🇨🇱', 'CLP', '$', 'IVA'),
        'PE' => $r('Perú', '🇵🇪', 'PEN', 'S/', 'IGV'),
        'EC' => $r('Ecuador', '🇪🇨', 'USD', '$', 'IVA'),
        'US' => $r('Estados Unidos', '🇺🇸', 'USD', '$', 'Sales Tax', ['paypal', 'binance']),
        'INTL' => $r('Internacional', '🌎', 'USD', '$', 'impuestos regionales', ['paypal', 'binance']),
    ],
];
