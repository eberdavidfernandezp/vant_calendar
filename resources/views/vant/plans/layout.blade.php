<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $nombre }} | VANT</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#1C1C1E] text-[#F0F1F2] font-sans">
<main class="max-w-3xl mx-auto px-6 py-12 space-y-12">
  <a href="{{ route('vant.home') }}#plans" class="text-[#BFC0C0]">← Volver a Planes</a>
  @php $cta = 'bg-[#5A738E] rounded px-6 py-3 font-bold uppercase'; @endphp
  <header class="space-y-4">
    <p class="tracking-widest text-[#5A738E]">{{ $nombre }}</p>
    <h1 class="text-4xl font-black">{{ $titular }}</h1>
    <p class="text-2xl"><s class="text-[#6E6E73]">{{ app(\App\Services\GeoPricingService::class)->format($antes) }}</s> <b>{{ app(\App\Services\GeoPricingService::class)->format($precio) }}/mes</b></p>
    <button type="button" data-open-plan="{{ $plan }}" class="{{ $cta }}">Quiero este plan</button>
  </header>
  @foreach (['¿Para quién es?' => $para, 'Lo que recibes' => $entregables, 'Bonus incluido GRATIS' => [$bonus], 'Cómo trabajamos' => ['Paso 1: Diagnóstico de tu marca y tus objetivos', 'Paso 2: Arquitectura visual', 'Paso 3: Ejecución y reportes']] as $seccion => $items)
    <section><h2 class="text-xl font-bold mb-3">{{ $seccion }}</h2>
      <ul class="bg-[#2C2C2E] border border-[#6E6E73]/40 rounded p-5 space-y-2 text-[#BFC0C0]">@foreach ($items as $item)<li>— {{ $item }}</li>@endforeach</ul>
    </section>
  @endforeach
  <section><h2 class="text-xl font-bold mb-3">Preguntas frecuentes</h2>
    @foreach (['¿Las Stories se cobran aparte?' => 'No, van incluidas como bonus del plan.', '¿Puedo cambiar de plan antes de enviar la solicitud?' => 'Sí, el formulario permite elegir otro.', '¿Enviar la solicitud me cobra algo?' => 'El formulario no procesa pagos; nuestro equipo te contacta.'] as $q => $r)
      <details class="border-b border-[#6E6E73]/40 py-3"><summary>{{ $q }}</summary><p class="text-[#BFC0C0]">{{ $r }}</p></details>
    @endforeach
  </section>
  <footer class="text-center space-y-4"><p class="text-2xl font-bold">Tu próxima publicación puede traer tu próximo cliente.</p>
    <button type="button" data-open-plan="{{ $plan }}" class="{{ $cta }}">Solicitar {{ $nombre }}</button></footer>
</main>
@include('vant.components.plan_command_palette')
</body>
</html>
