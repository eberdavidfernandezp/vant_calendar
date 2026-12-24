<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $project->client_name }} | VANT</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#F0F1F2] text-[#1C1C1E]">
<main class="max-w-5xl mx-auto px-5 py-8 space-y-8">
  <div class="flex flex-wrap justify-between gap-3">
    <a href="{{ route('vant.portfolio') }}" class="text-xs font-mono uppercase tracking-widest text-[#6E6E73] hover:text-[#1C1C1E]">← Volver al Portfolio</a>
    <span class="font-mono text-[11px] uppercase bg-[#1C1C1E] text-[#F0F1F2] rounded px-2 py-1">{{ \App\Models\PortfolioProject::CATEGORIES[$project->category] ?? $project->category }} · {{ $project->status === 'completed' ? 'Finalizado' : 'En curso' }}</span>
  </div>
  <header class="space-y-3">
    <h1 class="text-3xl sm:text-5xl font-black">{{ $project->client_name }}</h1>
    <p class="text-xl text-[#5A738E] font-bold">{{ $project->short_result }}</p>
    <p class="text-sm text-[#6E6E73]">{{ $project->plan_used }}</p>
    @if ($project->live_url)<a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="inline-block border border-[#1C1C1E] rounded-lg px-4 py-2 text-sm font-bold">Enlace en vivo ↗</a>@endif
  </header>
  @if ($project->before_label || $project->after_label)
    <section class="grid gap-4 md:grid-cols-2">
      <div class="border border-[#BFC0C0] rounded-2xl p-6 text-[#6E6E73]"><h2 class="font-mono text-xs mb-2">ANTES</h2><p>{{ $project->before_label }}</p></div>
      <div class="bg-[#1C1C1E] text-[#F0F1F2] border-l-4 border-[#5A738E] rounded-2xl p-6"><h2 class="font-mono text-xs mb-2 text-[#5A738E]">{{ $project->status === 'completed' ? 'DESPUÉS' : 'ACTUAL' }}</h2><p>{{ $project->after_label }}</p></div>
    </section>
  @endif
  @if ($project->instagram_posts)
    <section>
      <h2 class="text-xl font-bold mb-4">Resultados reales en Instagram</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 items-start">
        @foreach (array_slice($project->instagram_posts, 0, 5) as $url)
          <div class="min-w-0 bg-white rounded-xl overflow-hidden">
            <blockquote class="instagram-media" data-instgrm-permalink="{{ $url }}" data-instgrm-version="14" style="margin:0;width:100%;min-width:0;">
              <a href="{{ $url }}" target="_blank" rel="noopener" class="block p-4 underline">Ver publicación en Instagram ↗</a>
            </blockquote>
          </div>
        @endforeach
      </div>
      <script async src="https://www.instagram.com/embed.js"></script>
    </section>
  @endif
  <section class="bg-white border border-[#BFC0C0] rounded-2xl p-8 text-center space-y-4">
    <h2 class="text-2xl font-bold">¿Quieres potenciar tu negocio como lo hicimos con {{ $project->client_name }}?</h2>
    <a href="{{ route('vant.chat', ['custom' => 1, 'proyecto' => $project->client_name]) }}" class="inline-block bg-[#1C1C1E] hover:bg-[#5A738E] text-[#F0F1F2] rounded-lg px-6 py-3 font-bold">Cotizar un sistema similar</a>
  </section>
</main>
</body>
</html>
