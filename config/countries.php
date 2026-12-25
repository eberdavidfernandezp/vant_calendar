<?php
// Teléfono y documento fiscal por país (ISO-2). INTL es el valor por defecto.
$p = fn ($flag, $dial, $ph, $max, $tax = 'Tax ID / Documento Fiscal', $taxPh = 'Documento fiscal (opcional)') => compact('flag', 'dial', 'ph', 'max', 'tax', 'taxPh');
return [
    'VE' => $p('🇻🇪', '+58', '412 000 0000', 10, 'RIF', 'RIF (opcional) — Ej: J-12345678-9'),
    'UY' => $p('🇺🇾', '+598', '99 000 000', 9, 'RUT', 'RUT (opcional) — Ej: 210000000018'),
    'CO' => $p('🇨🇴', '+57', '300 000 0000', 10, 'NIT', 'NIT (opcional)'),
    'AR' => $p('🇦🇷', '+54', '9 11 0000 0000', 11, 'CUIT', 'CUIT (opcional)'),
    'CL' => $p('🇨🇱', '+56', '9 0000 0000', 9, 'RUT', 'RUT (opcional)'),
    'PE' => $p('🇵🇪', '+51', '912 345 678', 9),
    'EC' => $p('🇪🇨', '+593', '99 123 4567', 9),
    'MX' => $p('🇲🇽', '+52', '55 1234 5678', 10),
    'PA' => $p('🇵🇦', '+507', '6123 4567', 8),
    'US' => $p('🇺🇸', '+1', '305 123 4567', 10),
    'ES' => $p('🇪🇸', '+34', '612 345 678', 9),
    'INTL' => $p('🌎', '+1', '000 000 0000', 15),
];
