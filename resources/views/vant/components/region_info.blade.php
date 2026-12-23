@inject('geo', 'App\Services\GeoPricingService')
@php $d = $geo->data(); @endphp
<p class="my-6 text-xs opacity-70">Precios en {{ $d['currency'] }} ({{ $d['country_name'] }}).
@if ($d['exchange_rate_source']) Tasa: 1 USD = {{ number_format($d['exchange_rate'], 2, ',', '.') }} {{ $d['currency'] }} ({{ $d['exchange_rate_source'] }}). @endif
El total puede variar por impuestos de tu región ({{ $d['tax_note'] }}).</p>
