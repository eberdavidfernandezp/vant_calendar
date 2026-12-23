@extends('layouts.app')
@section('title', 'Proyecto del Portfolio')
@section('content')
@php $c = 'w-full rounded-lg border border-[#BFC0C0] bg-white text-gray-900 px-3 py-2'; @endphp
<form method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.portfolio.update', $project) : route('admin.portfolio.store') }}" class="max-w-2xl mx-auto p-4 space-y-3 text-gray-900 dark:text-[#F0F1F2]">
  @csrf
  @if ($project->exists) @method('PUT') @endif
  <a href="{{ route('admin.portfolio.index') }}" class="underline">← Volver</a>
  @if ($errors->any())<ul class="text-red-500 text-sm">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
  @foreach (['client_name' => 'Cliente / Marca', 'industry' => 'Industria', 'plan_used' => 'Plan aplicado', 'timeframe' => 'Periodo', 'before_label' => 'Antes', 'after_label' => 'Después / Actual', 'live_url' => 'Enlace en vivo', 'sort_order' => 'Orden'] as $n => $l)
    <label class="block text-sm">{{ $l }}<input name="{{ $n }}" value="{{ old($n, $project->$n) }}" class="{{ $c }}"></label>
  @endforeach
  @foreach (['category' => ['web' => 'Web', 'visual' => 'Visual', 'identidad' => 'Identidad'], 'status' => ['in_progress' => 'En curso', 'completed' => 'Finalizado']] as $n => $ops)
    <label class="block text-sm">{{ $n === 'category' ? 'Categoría' : 'Estado' }}<select name="{{ $n }}" class="{{ $c }}">@foreach ($ops as $v => $t)<option value="{{ $v }}" @selected(old($n, $project->$n) === $v)>{{ $t }}</option>@endforeach</select></label>
  @endforeach
  @foreach (['challenge' => 'El reto', 'solution' => 'La solución', 'client_quote' => 'Testimonio autorizado (opcional)'] as $n => $l)
    <label class="block text-sm">{{ $l }}<textarea name="{{ $n }}" rows="3" class="{{ $c }}">{{ old($n, $project->$n) }}</textarea></label>
  @endforeach
  @for ($i = 0; $i < 3; $i++)
    <div class="grid grid-cols-2 gap-2">
      <input name="metrics[{{ $i }}][label]" placeholder="Métrica {{ $i + 1 }}" value="{{ old("metrics.$i.label", $project->metrics_json[$i]['label'] ?? '') }}" class="{{ $c }}">
      <input name="metrics[{{ $i }}][value]" placeholder="Valor" value="{{ old("metrics.$i.value", $project->metrics_json[$i]['value'] ?? '') }}" class="{{ $c }}">
    </div>
  @endfor
  <label class="block text-sm">Imagen (JPG, PNG o WEBP, máx. 4 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block" onchange="const i = document.getElementById('preview'); if (this.files[0]) { i.src = URL.createObjectURL(this.files[0]); i.hidden = false; }"></label>
  <img id="preview" alt="Vista previa" src="{{ $project->imageUrl() }}" class="max-h-48 rounded-lg" @if (!$project->imageUrl()) hidden @endif>
  <label class="flex gap-2 text-sm"><input type="checkbox" name="is_public" value="1" @checked(old('is_public', $project->is_public))> Publicar (confirmo que los datos son reales y tengo autorización del cliente)</label>
  <button class="bg-[#5A738E] text-white rounded-lg px-5 py-3 font-bold">Guardar</button>
</form>
@endsection
