@extends('layouts.app')

@section('title', 'Dashboard - Vant Calendar')

@section('topbar')
    @include('calendar.components.month_nav', ['route' => 'dashboard'])
@endsection

@section('content')
@php
    $card = 'rounded-2xl border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] shadow-sm transition-colors duration-300';
    $muted = 'text-[#6E6E73] dark:text-[#BFC0C0]';
    $primary = 'rounded-full px-4 py-2 text-sm font-medium transition-opacity hover:opacity-80 bg-[#1C1C1E] text-[#F0F1F2] dark:bg-[#F0F1F2] dark:text-[#1C1C1E]';
    $secondary = 'rounded-full px-4 py-2 text-sm font-medium border border-[#BFC0C0]/60 dark:border-[#6E6E73]/60 transition-colors hover:border-[#5A738E]';
    $user = auth()->user()->name ?? 'VANT';
    $chartMax = max(1, $socialBreakdown->max('published'), $socialBreakdown->max('in_process'));
@endphp
<div class="space-y-4">
            @include('calendar.components.flash')

            <div>
                <h1 class="text-3xl font-medium">Buen día, {{ $user }}</h1>
                <p class="mt-1 text-sm {{ $muted }}">Controla tus publicaciones, monitorea el cumplimiento y gestiona el estado de {{ $monthName }}</p>
            </div>

            {{-- Fila 1 --}}
            <div class="grid gap-4 lg:grid-cols-3">
                <section class="p-5 flex flex-col {{ $card }}">
                    <h2 class="text-sm {{ $muted }}">Total planificado</h2>
                    <p class="mt-2 text-5xl font-semibold tabular-nums">{{ $totalPlanned }}</p>
                    <p class="text-sm {{ $muted }}">publicaciones en {{ $monthName }}</p>
                    <div class="mt-4 grid grid-cols-2 gap-2 text-center">
                        <a href="{{ route('calendar.create') }}" class="{{ $primary }}">+ Registrar</a>
                        <a href="{{ route('calendar.board') }}" class="{{ $secondary }}">Ver tablero</a>
                    </div>
                    <h3 class="mt-auto pt-5 text-xs {{ $muted }}">Por red social</h3>
                    <ul class="mt-2 grid grid-cols-5 gap-2 text-center">
                        @foreach ($socialCounts as $label => $count)
                            <li class="rounded-xl bg-[#F0F1F2] dark:bg-[#1C1C1E] py-2">
                                <span class="block text-xs {{ $muted }}">{{ $label }}</span>
                                <span class="block font-semibold tabular-nums">{{ $count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <div class="grid grid-cols-2 gap-4">
                    <section class="rounded-2xl p-5 flex flex-col justify-between gap-4 bg-[#5A738E] text-[#F0F1F2] shadow-sm">
                        <h2 class="text-sm">Publicados</h2>
                        <p class="text-3xl font-semibold tabular-nums">{{ $publishedCount }}</p>
                        <p class="text-xs">{{ $successRate }}% del mes</p>
                    </section>
                    @foreach ([['En proceso', $inProcessCount, 'Pendientes'], ['Con mockup', $withMockupCount, 'Listos visualmente'], ['Alertas activas', $pendingAlerts->count(), 'Requieren acción']] as [$title, $value, $badge])
                        <section class="p-5 flex flex-col justify-between gap-4 {{ $card }}">
                            <h2 class="text-sm {{ $muted }}">{{ $title }}</h2>
                            <p class="text-3xl font-semibold tabular-nums">{{ $value }}</p>
                            <p class="text-xs {{ $muted }}">{{ $badge }}</p>
                        </section>
                    @endforeach
                </div>

                <section class="p-5 flex flex-col {{ $card }}">
                    <h2 class="font-medium">Rendimiento por red</h2>
                    <p class="text-xs {{ $muted }}">Publicados vs en proceso en {{ $monthName }}</p>
                    <div class="mt-3 flex gap-4 text-xs {{ $muted }}">
                        <span class="flex items-center gap-1.5"><i class="h-2.5 w-2.5 rounded-sm bg-[#5A738E]"></i>Publicados</span>
                        <span class="flex items-center gap-1.5"><i class="h-2.5 w-2.5 rounded-sm bg-[#1C1C1E] dark:bg-[#F0F1F2]"></i>En proceso</span>
                    </div>
                    <div class="mt-4 flex flex-1 items-stretch justify-between gap-3 min-h-[10rem]">
                        @foreach ($socialBreakdown as $red)
                            <div class="flex flex-1 flex-col items-center gap-2" role="img" aria-label="{{ $red['label'] }}: {{ $red['published'] }} publicados, {{ $red['in_process'] }} en proceso">
                                <div class="flex w-full flex-1 items-end justify-center gap-1 border-b border-[#BFC0C0]/40 dark:border-[#6E6E73]/40">
                                    @foreach (['published' => 'bg-[#5A738E]', 'in_process' => 'bg-[#1C1C1E] dark:bg-[#F0F1F2]'] as $key => $color)
                                        <div class="relative w-3 rounded-t-md {{ $color }}" style="height: {{ round($red[$key] / $chartMax * 85) }}%">
                                            @if ($red[$key])<span class="absolute -top-4 inset-x-0 text-center text-[11px] tabular-nums">{{ $red[$key] }}</span>@endif
                                        </div>
                                    @endforeach
                                </div>
                                <span class="text-xs {{ $muted }}">{{ $red['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Fila 2 --}}
            <div class="grid gap-4 lg:grid-cols-3">
                <section class="self-start p-5 {{ $card }}">
                    <h2 class="font-medium">Progreso del mes</h2>
                    <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-[#F0F1F2] dark:bg-[#1C1C1E]" role="progressbar" aria-valuenow="{{ $successRate }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progreso del mes">
                        <div class="h-full rounded-full bg-[#5A738E]" style="width: {{ $successRate }}%"></div>
                    </div>
                    <div class="mt-2 flex justify-between text-sm tabular-nums">
                        <span>{{ $publishedCount }} / {{ $totalPlanned }}</span>
                        <span class="{{ $muted }}">{{ $successRate }}%</span>
                    </div>
                </section>

                <section class="lg:col-span-2 min-w-0 p-5 {{ $card }}" x-data="{ q: '' }">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="font-medium">Publicaciones recientes</h2>
                        <input type="search" x-model="q" placeholder="Buscar" aria-label="Buscar por copy o red social" class="w-full sm:w-56 rounded-full border-[#BFC0C0]/60 dark:border-[#6E6E73]/60 bg-transparent px-4 py-1.5 text-sm focus:border-[#5A738E] focus:ring-[#5A738E]">
                    </div>
                    <div class="mt-3 overflow-x-auto">
                        <table class="w-full min-w-[34rem] text-left text-sm">
                            <thead class="text-xs {{ $muted }}">
                                <tr>
                                    @foreach (['ID', 'Contenido / copy', 'Red social', 'Estado', 'Fecha', 'Acción'] as $th)
                                        <th scope="col" class="py-2 pr-3 font-medium">{{ $th }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentActivities as $item)
                                    @php
                                        $network = collect(['instagram' => 'Instagram', 'tiktok' => 'TikTok', 'x' => 'X', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook'])
                                            ->first(fn ($name, $key) => ! empty($item->socialMedia?->$key), 'General');
                                        $copy = $item->copyRecord->copy ?? 'Sin copy registrado';
                                        [$state, $stateClass] = match (true) {
                                            $item->status === 'publicado' => ['Publicado', 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:border-emerald-500/60 dark:text-emerald-200'],
                                            $item->ig_publish_status === 'failed' => ['Error', 'bg-red-100 text-red-800 dark:bg-red-950/80 dark:border-red-500/60 dark:text-red-200'],
                                            default => ['En proceso', 'bg-[#5A738E]/15 text-[#3F5368] dark:bg-amber-950/80 dark:border-amber-500/60 dark:text-amber-200'],
                                        };
                                    @endphp
                                    <tr class="border-t border-[#BFC0C0]/40 dark:border-[#6E6E73]/40" data-s="{{ mb_strtolower($copy.' '.$network) }}" x-show="$el.dataset.s.includes(q.trim().toLowerCase())">
                                        <td class="py-2.5 pr-3 tabular-nums {{ $muted }}">#{{ $item->id_calendar }}</td>
                                        <td class="py-2.5 pr-3 max-w-[16rem] truncate">{{ $copy }}</td>
                                        <td class="py-2.5 pr-3">{{ $network }}</td>
                                        <td class="py-2.5 pr-3"><span class="inline-block whitespace-nowrap rounded-full border border-transparent px-2.5 py-0.5 text-xs {{ $stateClass }}">{{ $state }}</span></td>
                                        <td class="py-2.5 pr-3 whitespace-nowrap tabular-nums {{ $muted }}">{{ sprintf('%02d/%02d', $item->date->day, $item->date->month) }} {{ substr($item->date->hour, 0, 5) }}</td>
                                        <td class="py-2.5"><a href="{{ route('calendar.show', $item->id_calendar) }}" class="font-medium text-[#5A738E] dark:text-[#BFC0C0] hover:underline">Ver</a></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="py-8 text-center {{ $muted }}">No hay publicaciones este mes</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
</div>
@endsection
