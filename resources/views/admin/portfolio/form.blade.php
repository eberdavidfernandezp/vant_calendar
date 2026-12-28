@extends('layouts.app')
@section('title', 'Proyecto del Portfolio')
@section('content')
@php
  $c = 'w-full rounded-xl border border-[#BFC0C0]/60 dark:border-[#6E6E73]/60 bg-white dark:bg-[#1C1C1E] text-[#1C1C1E] dark:text-[#F0F1F2] px-3 py-2 focus:border-[#5A738E] focus:outline-none';
  $l = 'block text-[11px]    mb-1';
  $box = 'rounded-2xl border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] shadow-sm p-5 space-y-3';
  $posts = old('instagram_posts', $project->instagram_posts ?? []);
@endphp
<form method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.portfolio.update', $project) : route('admin.portfolio.store') }}" class="max-w-2xl mx-auto space-y-4">
  @csrf
  @if ($project->exists) @method('PUT') @endif
  <a href="{{ route('admin.portfolio.index') }}" class="underline">← Volver</a>
  <h1 class="text-3xl font-medium">Proyecto del Portfolio</h1>
  @if ($errors->any())<ul class="text-red-500 text-sm">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
  <section class="{{ $box }}">
    <h2 class="font-medium">1. Vista miniatura (página principal del portfolio)</h2>
    <div><label class="{{ $l }}" for="client_name">Cliente / Marca</label><input id="client_name" name="client_name" required maxlength="100" value="{{ old('client_name', $project->client_name) }}" class="{{ $c }}"></div>
    <div><label class="{{ $l }}" for="category">Categoría</label><select id="category" name="category" class="{{ $c }}">@foreach (\App\Models\PortfolioProject::CATEGORIES as $v => $t)<option value="{{ $v }}" @selected(old('category', $project->category) === $v)>{{ $t }}</option>@endforeach</select></div>
    <div><label class="{{ $l }}" for="status">Estado</label><select id="status" name="status" class="{{ $c }}"><option value="in_progress">En curso</option><option value="completed" @selected(old('status', $project->status) === 'completed')>Completado</option></select></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_public" value="1" role="switch" class="accent-[#5A738E]" @checked(old('is_public', $project->is_public))> Público (confirmo que los datos son reales y tengo autorización)</label>
    <div><label class="{{ $l }}" for="short_result">Resultado destacado</label><input id="short_result" name="short_result" required maxlength="140" placeholder="Ecosistema web + captación por WhatsApp" value="{{ old('short_result', $project->short_result) }}" class="{{ $c }}"></div>
    <div><label class="{{ $l }}" for="image">Portada (JPG, PNG o WEBP, máx. 4 MB)</label>
      <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" onchange="const i = document.getElementById('preview'); if (this.files[0]) { i.src = URL.createObjectURL(this.files[0]); i.hidden = false; }">
      <img id="preview" alt="Vista previa" src="{{ $project->imageUrl() }}" class="max-h-40 rounded-lg mt-2" @if (!$project->imageUrl()) hidden @endif></div>
  </section>
  <section class="{{ $box }}">
    <h2 class="font-medium">2. Página de detalle (caso de éxito)</h2>
    @foreach (['before_label' => 'Antes (problema o punto de partida)', 'after_label' => 'Después / Actual (resultado real)', 'plan_used' => 'Plan aplicado', 'live_url' => 'Enlace en vivo (opcional)'] as $n => $texto)
      <div><label class="{{ $l }}" for="{{ $n }}">{{ $texto }}</label><input id="{{ $n }}" name="{{ $n }}" value="{{ old($n, $project->$n) }}" class="{{ $c }}" @required($n === 'plan_used')></div>
    @endforeach
    <p class="{{ $l }}">Galería de evidencia real — Instagram · <span id="count"></span> / 5 posts</p>
    @for ($i = 0; $i < 5; $i++)
      <div class="flex gap-2 items-center">
        <input name="instagram_posts[]" type="url" aria-label="Post {{ $i + 1 }}" placeholder="https://www.instagram.com/p/..." value="{{ $posts[$i] ?? '' }}" class="{{ $c }}" data-post>
        <a target="_blank" rel="noopener" class="underline text-sm" hidden>Abrir</a>
      </div>
    @endfor
  </section>
  <button class="sticky bottom-3 w-full bg-[#1C1C1E] dark:bg-[#F0F1F2] text-[#F0F1F2] dark:text-[#1C1C1E] hover:opacity-80 rounded-full py-3 font-medium">Guardar cambios</button>
</form>
<script>
  const posts = [...document.querySelectorAll('[data-post]')];
  const refresh = () => {
    posts.forEach(i => { const a = i.nextElementSibling, ok = /^https:\/\/(www\.)?instagram\.com\/(p|reel)\//.test(i.value); a.hidden = !ok; if (ok) a.href = i.value; });
    document.getElementById('count').textContent = posts.filter(i => i.value.trim()).length;
  };
  posts.forEach(i => i.addEventListener('input', refresh)); refresh();
</script>
@endsection
