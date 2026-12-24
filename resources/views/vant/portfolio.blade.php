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
  <a href="{{ route('vant.home') }}" class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-[#6E6E73] hover:text-[#1C1C1E]">← Volver al Inicio</a>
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
      <a href="{{ route('vant.portfolio.show', $project) }}" data-status="{{ $project->status }}" class="flex flex-col bg-white border border-[#BFC0C0] rounded-2xl overflow-hidden shadow-sm hover:border-[#5A738E] hover:shadow-md transition-all duration-300">
        @if ($project->imageUrl())<img loading="lazy" src="{{ $project->imageUrl() }}" alt="{{ $project->client_name }}" class="w-full h-48 object-cover">@endif
        <div class="p-5 space-y-2 flex-1 flex flex-col">
          <p class="font-mono text-[11px] uppercase text-[#5A738E]">{{ \App\Models\PortfolioProject::CATEGORIES[$project->category] ?? $project->category }} · {{ $project->status === 'completed' ? 'Finalizado' : 'En curso' }}</p>
          <h2 class="font-bold">{{ $project->client_name }}</h2>
          <p class="text-lg font-black flex-1">{{ $project->short_result ?: $project->after_label }}</p>
          <span class="text-sm font-bold">Ver caso →</span>
        </div>
      </a>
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
