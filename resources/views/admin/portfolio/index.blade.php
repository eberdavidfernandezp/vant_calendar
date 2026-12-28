@extends('layouts.app')
@section('title', 'Gestionar Portfolio')
@section('content')
<style>[x-cloak]{display:none!important}</style>
@php $item = 'w-full text-left flex items-center gap-2.5 px-4 py-2.5 text-sm transition'; @endphp
<div class="max-w-5xl mx-auto space-y-3 pb-40">
  <div class="flex justify-between items-center gap-3"><h1 class="text-3xl font-medium">Portfolio</h1><a href="{{ route('admin.portfolio.create') }}" class="rounded-full px-4 py-2 text-sm font-medium bg-[#1C1C1E] dark:bg-[#F0F1F2] text-[#F0F1F2] dark:text-[#1C1C1E] hover:opacity-80">+ Nuevo proyecto</a></div>
  @if (session('success') || session('ok'))<p role="status" class="border border-[#5A738E] rounded-lg p-2 text-sm">{{ session('success') ?? session('ok') }}</p>@endif
  @forelse ($projects as $project)
    <div x-data="{ open: false }" @click="open = !open" @click.outside="open = false" @keydown.escape.window="open = false" class="relative bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0]/40 dark:border-[#6E6E73]/30 rounded-2xl shadow-sm p-4 flex items-center justify-between gap-3 cursor-pointer hover:border-[#5A738E] transition">
      @if ($project->imageUrl())
        <img src="{{ $project->imageUrl() }}" alt="" class="w-14 h-14 object-cover rounded-lg border border-[#BFC0C0]/30 shrink-0">
      @else
        <div class="w-14 h-14 rounded-lg border border-[#BFC0C0]/30 shrink-0"></div>
      @endif
      <div class="min-w-0 flex-1">
        <p class="truncate font-medium text-[#1C1C1E] dark:text-[#F0F1F2]">{{ $project->client_name }}</p>
        <p class="truncate text-xs text-[#6E6E73] dark:text-[#BFC0C0]">{{ $project->status === 'completed' ? 'Finalizado' : 'En curso' }} · {{ \App\Models\PortfolioProject::CATEGORIES[$project->category] ?? $project->category }}</p>
      </div>
      <button type="button" aria-haspopup="true" :aria-expanded="open" aria-label="Acciones de {{ $project->client_name }}" class="shrink-0 flex items-center gap-1.5">
        <span class="rounded-full px-2.5 py-1 text-xs {{ $project->is_public ? 'bg-[#5A738E]/15 text-[#3F5368] dark:text-[#BFC0C0]' : 'bg-[#6E6E73]/15 text-[#6E6E73] dark:text-[#BFC0C0]' }}">{{ $project->is_public ? 'Público' : 'Oculto' }}</span>
        <svg class="w-4 h-4 text-[#6E6E73] transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
      </button>
      <div x-show="open" x-cloak @click.stop x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95 -translate-y-1" x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
           class="absolute right-3 top-[calc(100%-4px)] z-50 w-48 cursor-default bg-white dark:bg-[#1C1C1E] border border-[#BFC0C0]/50 dark:border-[#6E6E73]/40 rounded-xl shadow-2xl overflow-hidden py-1">
        <a href="{{ route('admin.portfolio.edit', $project) }}" class="{{ $item }} text-[#1C1C1E] dark:text-[#F0F1F2] hover:bg-[#F0F1F2] dark:hover:bg-[#2C2C2E]"><svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L20 8l-4-4L4 16z"/></svg> Editar proyecto</a>
        <form method="POST" action="{{ route('admin.portfolio.toggle', $project) }}">@csrf @method('PATCH')<button type="submit" class="{{ $item }} font-medium text-[#5A738E] hover:bg-[#F0F1F2] dark:hover:bg-[#2C2C2E]">@if ($project->is_public) <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18M10 6a9 9 0 0 1 12 6 13 13 0 0 1-3 4M6 7a13 13 0 0 0-4 5s4 7 10 7a9 9 0 0 0 4-1"/></svg> Ocultar proyecto @else <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7zM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/></svg> Mostrar y publicar @endif</button></form>
        <div class="border-t border-[#BFC0C0]/30 dark:border-[#6E6E73]/30 my-1"></div>
        <form method="POST" action="{{ route('admin.portfolio.destroy', $project) }}" onsubmit="return confirm('¿Eliminar este proyecto?')">@csrf @method('DELETE')<button type="submit" class="{{ $item }} font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30"><svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg> Eliminar</button></form>
      </div>
    </div>
  @empty
    <p>Todavía no hay proyectos.</p>
  @endforelse
</div>
@endsection
