@php
$local = app()->environment('local');
$stats = collect(config('portfolio.stats'))->filter(fn ($s) => $s[1] || $local);
@endphp
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Portfolio | VANT</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#F0F1F2] text-[#1C1C1E]">
<p aria-hidden="true" class="fixed bottom-0 right-0 -z-0 text-[22vw] font-black leading-none text-[#1C1C1E]/[0.04] pointer-events-none">VANT</p>
<main class="relative max-w-6xl mx-auto px-5 sm:px-8 py-10">
  <a href="{{ route('vant.home') }}" class="text-[#6E6E73] text-sm">← Volver al inicio</a>
  <header class="my-10 max-w-3xl space-y-4">
    <p class="font-mono text-xs text-[#5A738E]">// SYS_PROOF · PORTFOLIO &amp; MÉTRICAS</p>
    <h1 class="text-3xl sm:text-5xl font-black">NO MOSTRAMOS DECORACIONES. MOSTRAMOS DATOS.</h1>
    <p class="text-[#6E6E73]">Casos de estudio, marcas en desarrollo activo y evidencia de cómo nuestros sistemas visuales y contenido estratégico generan alcance, autoridad y prospectos en redes sociales.</p>
  </header>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-12">
    @foreach ($stats as [$label, $valor, $sub])
      <div class="bg-white border border-[#BFC0C0] rounded-xl p-4"><p class="text-3xl font-black">{{ $valor ?? '—' }}</p><p class="text-sm">{{ $label }}</p><p class="text-xs text-[#6E6E73]">{{ $sub }}</p></div>
    @endforeach
  </div>
  <div class="inline-flex flex-wrap gap-1 rounded-lg mb-6 text-sm">
    @foreach (['all' => 'Todos', 'completed' => 'Finalizados (Casos de Éxito)', 'in_progress' => 'En Curso (Trabajando Actualmente)'] as $id => $texto)
      <button type="button" data-filter="{{ $id }}" class="rounded border px-3 py-2 {{ $id === 'all' ? 'bg-[#1C1C1E] text-[#F0F1F2] border-[#1C1C1E]' : 'text-[#6E6E73] border-[#BFC0C0]' }}">{{ $texto }}</button>
    @endforeach
  </div>
  <p id="vacio" class="hidden text-[#6E6E73] mb-6">Pronto publicaremos casos en esta categoría.</p>
  <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    @foreach ($projects as $project)
      @php
        $i = $project->id;
        $p = ['status' => $project->status, 'client' => $project->client_name, 'industry' => $project->industry, 'plan' => $project->plan_used, 'time' => $project->timeframe,
          'challenge' => $project->challenge, 'solution' => $project->solution, 'image' => $project->imageUrl(), 'before' => $project->before_label, 'after' => $project->after_label,
          'metrics' => array_column($project->metrics_json ?? [], 'value', 'label'), 'quote' => $project->client_quote];
      @endphp
      <article data-status="{{ $p['status'] }}" class="bg-white/90 border border-[#BFC0C0] shadow-sm hover:shadow-md rounded-2xl overflow-hidden hover:border-[#5A738E] transition-all duration-300 flex flex-col">
        @if ($p['image'])<img loading="lazy" src="{{ $p['image'] }}" alt="Proyecto {{ $p['client'] }}" class="w-full h-44 object-cover grayscale hover:grayscale-0 transition-all duration-500">@endif
        <div class="p-5 space-y-3 flex-1 flex flex-col">
          <p class="font-mono text-xs {{ $p['status'] === 'completed' ? 'bg-[#1C1C1E] text-[#F0F1F2]' : 'bg-[#5A738E] text-[#F0F1F2]' }} self-start px-2 py-1 rounded">[ {{ $p['status'] === 'completed' ? 'FINALIZADO' : 'EN CURSO' }} ]</p>
          <h2 class="font-bold">{{ $p['client'] }}</h2>
          <p class="text-xs text-[#6E6E73]">{{ $p['industry'] }} · {{ $p['plan'] }} · {{ $p['time'] }}</p>
          <p class="text-sm"><b>El Reto:</b> {{ $p['challenge'] }}</p>
          <div class="grid grid-cols-3 gap-2 text-center">
            @foreach ($p['metrics'] as $label => $valor)<div class="bg-[#F0F1F2] rounded p-2"><b>{{ $valor }}</b><p class="text-[10px] text-[#6E6E73]">{{ $label }}</p></div>@endforeach
          </div>
          @if ($p['quote'])<blockquote class="text-sm italic text-[#6E6E73]">“{{ $p['quote'] }}”</blockquote>@endif
          @if ($project->live_url)<a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="text-sm underline">Ver en vivo ↗</a>@endif
          <button type="button" onclick="document.getElementById('caso{{ $i }}').showModal()" class="border border-[#6E6E73] rounded-lg p-2 text-sm">Ver Antes vs. Después</button>
        </div>
        <dialog id="caso{{ $i }}" class="bg-white text-[#1C1C1E] border border-[#6E6E73] rounded-xl p-6 max-w-md w-[92%] backdrop:bg-black/75">
          <form method="dialog" class="text-right"><button>✕</button></form>
          <h3 class="font-bold mb-3">{{ $p['client'] }}</h3>
          <p class="bg-[#F0F1F2] rounded p-3 mb-2"><b>Antes:</b> {{ $p['before'] }}</p>
          <p class="border border-[#5A738E] rounded p-3 mb-3"><b>{{ $p['status'] === 'completed' ? 'Después' : 'Actual' }}:</b> {{ $p['after'] }}</p>
          <p class="text-sm text-[#6E6E73]">{{ $p['solution'] }}</p>
        </dialog>
      </article>
    @endforeach
  </div>
  <p class="text-xs text-[#6E6E73] mt-8">⚠️ Nota de integridad: Las métricas y capturas de Insights se publican únicamente con autorización escrita de cada cliente.</p>
  <section class="mt-12 text-center bg-white border border-[#BFC0C0] rounded-2xl p-8 space-y-4">
    <h2 class="text-2xl font-bold">¿Quieres que tu marca sea el próximo caso de éxito?</h2>
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
      <a href="{{ route('vant.home') }}#plans" class="bg-[#1C1C1E] text-[#F0F1F2] hover:bg-[#5A738E] rounded-lg px-5 py-3">Ver Planes y Precios</a>
      <a href="{{ route('vant.chat', ['custom' => 1]) }}" class="bg-[#1C1C1E] text-[#F0F1F2] hover:bg-[#5A738E] rounded-lg px-5 py-3 font-bold">Cotizar Proyecto a Medida →</a>
    </div>
  </section>
</main>
<script>
document.querySelectorAll('[data-filter]').forEach(b => b.onclick = () => {
  let n = 0;
  document.querySelectorAll('[data-filter]').forEach(x => (['bg-[#1C1C1E]', 'text-[#F0F1F2]', 'border-[#1C1C1E]'].forEach(k => x.classList.toggle(k, x === b)), ['text-[#6E6E73]', 'border-[#BFC0C0]'].forEach(k => x.classList.toggle(k, x !== b))));
  document.querySelectorAll('[data-status]').forEach(c => { c.hidden = b.dataset.filter !== 'all' && c.dataset.status !== b.dataset.filter; c.style.display = c.hidden ? 'none' : ''; n += !c.hidden; });
  document.getElementById('vacio').classList.toggle('hidden', n > 0);
});
</script>
</body>
</html>
