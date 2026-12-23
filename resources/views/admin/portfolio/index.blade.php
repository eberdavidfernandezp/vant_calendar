@extends('layouts.app')
@section('title', 'Gestionar Portfolio')
@section('content')
<div class="max-w-5xl mx-auto p-4 space-y-4 text-gray-900 dark:text-[#F0F1F2]">
  <div class="flex justify-between items-center gap-3"><h1 class="text-xl font-bold">Portfolio</h1><a href="{{ route('admin.portfolio.create') }}" class="bg-[#5A738E] text-white rounded-lg px-4 py-2">+ Nuevo proyecto</a></div>
  @if (session('ok'))<p class="border border-[#5A738E] rounded p-2">{{ session('ok') }}</p>@endif
  @forelse ($projects as $p)
    <div class="flex flex-wrap items-center gap-3 border border-[#6E6E73]/40 rounded-xl p-3">
      @if ($p->imageUrl())<img src="{{ $p->imageUrl() }}" alt="" class="w-20 h-14 object-cover rounded">@endif
      <div class="flex-1 min-w-0"><b>{{ $p->client_name }}</b><p class="text-xs">{{ $p->status === 'completed' ? 'FINALIZADO' : 'EN CURSO' }} · {{ ucfirst($p->category) }}</p></div>
      <form method="POST" action="{{ route('admin.portfolio.toggleVisibility', $p) }}">@csrf @method('PATCH')<button role="switch" aria-checked="{{ $p->is_public ? 'true' : 'false' }}" class="rounded-full border px-3 py-1 text-xs {{ $p->is_public ? 'bg-[#5A738E] text-white' : '' }}">{{ $p->is_public ? '● Público' : '○ Oculto' }}</button></form>
      <a href="{{ route('admin.portfolio.edit', $p) }}" class="underline">Editar</a>
      <form method="POST" action="{{ route('admin.portfolio.destroy', $p) }}" onsubmit="return confirm('¿Eliminar este proyecto?')">@csrf @method('DELETE')<button class="text-red-500">Eliminar</button></form>
    </div>
  @empty
    <p>Todavía no hay proyectos.</p>
  @endforelse
</div>
@endsection
