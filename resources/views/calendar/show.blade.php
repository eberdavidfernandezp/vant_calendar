@extends('layouts.app')

@section('title', 'Detalle de Publicación - Vant Calendar')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
    <h1 class="text-3xl font-medium">Detalle de la publicación</h1>
    <p class="mt-1 text-sm text-[#6E6E73] dark:text-[#6E6E73] dark:text-[#BFC0C0]">Información detallada del contenido seleccionado</p>
</div>

        @include('calendar.components.flash')

        <!-- Tarjeta Principal de Información -->
        <div class="rounded-2xl border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] shadow-sm p-6 space-y-6">
            
            <!-- Fila 0: Estado Interactivo -->
            <div class="flex justify-between items-center bg-[#6E6E73]/20 p-4 rounded-xl border border-[#BFC0C0] dark:border-[#6E6E73]">
                <div>
                    <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold">Estado actual</span>
                    <span class="text-xs text-[#1C1C1E] dark:text-[#F0F1F2]">Pulsa el estado para cambiarlo</span>
                </div>
                <div>
                    <form action="{{ route('calendar.toggleStatus', $calendar->id_calendar) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" title="Haz clic para alternar el estado" class="focus:outline-none transition-opacity hover:opacity-80">
                            @if($calendar->status === 'publicado')
                                <span class="border bg-emerald-100 border-transparent text-emerald-800 dark:bg-emerald-950/80 dark:border-emerald-500/60 dark:text-emerald-200 py-1.5 px-3 rounded-full text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer shadow">
                                    <span class="w-2 h-2 rounded-full bg-current"></span> Publicado 
                                </span>
                            @else
                                <span class="border border-transparent bg-[#5A738E]/15 text-[#3F5368] dark:bg-amber-950/80 dark:border-amber-500/60 dark:text-amber-200 py-1.5 px-3 rounded-full text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer shadow">
                                    <span class="w-2 h-2 rounded-full bg-current"></span> En proceso 
                                </span>
                            @endif
                        </button>
                    </form>
                </div>
            </div>

            @if($calendar->socialMedia?->instagram)
                @php
                    [$igLabel, $igClasses] = match ($calendar->ig_publish_status) {
                        'processing' => ['Publicando', 'bg-[#5A738E]/15 text-[#3F5368] border-transparent dark:bg-amber-950/80 dark:border-amber-500/60 dark:text-amber-200'],
                        'published' => ['Publicado', 'bg-emerald-100 border-transparent text-emerald-800 dark:bg-emerald-950/80 dark:border-emerald-500/60 dark:text-emerald-200'],
                        'failed' => ['Error', 'bg-red-100 border-transparent text-red-800 dark:bg-red-950/80 dark:border-red-500/60 dark:text-red-200'],
                        default => $calendar->status === 'publicado'
                            ? ['Publicado manualmente', 'bg-[#F0F1F2] dark:bg-[#1C1C1E] text-[#6E6E73] dark:text-[#BFC0C0] border-[#BFC0C0] dark:border-[#6E6E73]']
                            : ['Programado', 'bg-[#F0F1F2] dark:bg-[#1C1C1E] text-[#1C1C1E] dark:text-[#F0F1F2] border-[#BFC0C0] dark:border-[#6E6E73]'],
                    };
                @endphp
                <div class="flex flex-wrap justify-between items-center gap-3 bg-[#F0F1F2] dark:bg-[#1C1C1E] p-4 rounded-xl border border-[#BFC0C0] dark:border-[#6E6E73]">
                    <div>
                        <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold">Instagram</span>
                        <span class="inline-block mt-1 border py-1 px-3 rounded-full text-xs font-semibold {{ $igClasses }}">{{ $igLabel }}</span>
                        @if($calendar->ig_error_message)
                            <span class="block mt-2 text-xs border rounded-full px-2 py-1 bg-red-100 border-transparent text-red-800 dark:bg-red-950/80 dark:border-red-500/60 dark:text-red-200">{{ $calendar->ig_error_message }}</span>
                        @endif
                    </div>
                    @can('manage-portfolio')
                        @if(!$calendar->ig_media_id && $calendar->status !== 'publicado' && $calendar->ig_publish_status !== 'processing')
                            <form action="{{ route('calendar.publishInstagram', $calendar->id_calendar) }}" method="POST"
                                  onsubmit="if (!confirm('¿Publicar ahora en la cuenta de Instagram?')) return false; this.querySelector('button').disabled = true;">
                                @csrf
                                <button type="submit" class="bg-[#1C1C1E] dark:bg-[#F0F1F2] text-[#F0F1F2] dark:text-[#1C1C1E] hover:opacity-80 disabled:opacity-50 px-4 py-2 rounded-full text-sm font-semibold transition shadow">
                                    Publicar en Instagram ahora
                                </button>
                            </form>
                        @endif
                    @endcan
                </div>
            @endif

            <!-- Fila 1: Fecha, Hora y Red Social -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-b border-[#BFC0C0]/60 dark:border-[#6E6E73]/40 pb-4">
                <div>
                    <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold">Fecha</span>
                    <span class="text-lg font-medium text-[#1C1C1E] dark:text-[#F0F1F2]">
                        {{ isset($calendar->date) ? $calendar->date->day . '/' . $calendar->date->month . '/' . $calendar->date->year : 'Sin dato' }}
                    </span>
                </div>
                <div>
                    <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold">Hora (24h)</span>
                    <span class="text-lg font-medium text-[#1C1C1E] dark:text-[#F0F1F2]">{{ $calendar->date->hour ?? 'Sin dato' }}</span>
                </div>
                <div>
                    <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold">Red social</span>
                    @php
                        $badgeClasses = 'bg-gray-700 text-gray-300';
                        $socialName = 'Sin dato';
                        if ($calendar->socialMedia) {
                            if ($calendar->socialMedia->instagram) { $socialName = 'Instagram'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                            elseif ($calendar->socialMedia->tiktok) { $socialName = 'TikTok'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                            elseif ($calendar->socialMedia->x) { $socialName = 'X'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                            elseif ($calendar->socialMedia->linkedin) { $socialName = 'LinkedIn'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                            elseif ($calendar->socialMedia->facebook) { $socialName = 'Facebook'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                        }
                    @endphp
                    <span class="inline-block mt-1 {{ $badgeClasses }} py-1 px-3 rounded-full text-xs font-semibold">
                        {{ $socialName }}
                    </span>
                </div>
            </div>

            <!-- Fila 2: Tipo de Contenido y Recurso -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b border-[#BFC0C0]/60 dark:border-[#6E6E73]/40 pb-4">
                <div>
                    <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold">Tipo de Contenido</span>
                    <span class="text-[#1C1C1E] dark:text-[#F0F1F2]">
                        @if($calendar->contentType)
                            @if($calendar->contentType->community) Community 
                            @elseif($calendar->contentType->marketing) Marketing 
                            @elseif($calendar->contentType->institutional) Institutional 
                            @else Sin dato @endif
                        @else Sin dato @endif
                    </span>
                </div>
                <div>
                    <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold">Formato / Recurso</span>
                    <span class="text-[#1C1C1E] dark:text-[#F0F1F2]">
                        @if($calendar->mediaResource)
                            @if($calendar->mediaResource->reel) Reel 
                            @elseif($calendar->mediaResource->carrusel) Carrusel 
                            @elseif($calendar->mediaResource->static_post) Post Estático 
                            @elseif($calendar->mediaResource->storie) Storie 
                            @else General @endif
                        @else Sin dato @endif
                    </span>
                </div>
            </div>

            <!-- Fila 3: Feed y CTA -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b border-[#BFC0C0]/60 dark:border-[#6E6E73]/40 pb-4">
                <div>
                    <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold">Feed / Ubicación</span>
                    <span class="text-[#1C1C1E] dark:text-[#F0F1F2]">{{ $calendar->feed->feed_txt ?? 'Sin dato' }}</span>
                </div>
                <div>
                    <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold">Llamado a la Acción (CTA)</span>
                    <span class="inline-block mt-1 bg-[#6E6E73]/30 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#BFC0C0] dark:border-[#6E6E73] px-2.5 py-1 rounded-full text-xs">
                        {{ $calendar->cta->cta_txt ?? 'Sin dato' }}
                    </span>
                </div>
            </div>

            <!-- Fila 4: Copy completo -->
            <div class="border-b border-[#BFC0C0]/60 dark:border-[#6E6E73]/40 pb-4">
                <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold mb-1">Copy de la Publicación</span>
                <div class="bg-white dark:bg-[#2C2C2E] p-4 rounded-xl border border-[#BFC0C0] dark:border-[#6E6E73] text-[#1C1C1E] dark:text-[#F0F1F2] whitespace-pre-wrap text-sm leading-relaxed">
                    {{ $calendar->copyRecord->copy ?? 'Sin dato' }}
                </div>
            </div>

            <!-- Fila 5: Mockup / Archivo Visual Completo -->
            <div>
                <span class="block text-xs text-[#6E6E73] dark:text-[#BFC0C0] font-semibold mb-2">Mockup / Archivo Visual</span>
                @if(!empty($calendar->mockup) && !empty(trim($calendar->mockup->mockup)))
                    @php
                        $filePath = $calendar->mockup->mockup;
                        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    @endphp

                    <div class="bg-white dark:bg-[#2C2C2E] p-4 rounded-xl border border-[#BFC0C0] dark:border-[#6E6E73] flex flex-col items-center justify-center">
                        @if(in_array($extension, ['jpeg', 'jpg', 'png']))
                            <a href="{{ asset($filePath) }}" target="_blank" title="Abrir imagen en tamaño completo">
                                <img src="{{ asset($filePath) }}" alt="Mockup Completo" class="max-h-96 rounded-xl border border-[#BFC0C0] dark:border-[#6E6E73] object-contain hover:opacity-95 transition shadow-md">
                            </a>
                        @elseif(in_array($extension, ['mp4', 'mov']))
                            <video src="{{ asset($filePath) }}" controls class="max-h-96 w-full rounded-xl border border-[#BFC0C0] dark:border-[#6E6E73] shadow-md"></video>
                        @else
                            <a href="{{ asset($filePath) }}" target="_blank" class="text-[#5A738E] hover:text-[#1C1C1E] dark:hover:text-[#F0F1F2] underline text-sm">
                                Ver o descargar archivo
                            </a>
                        @endif
                    </div>
                @else
                    <span class="text-[#6E6E73] text-sm italic">No se adjuntó ningún archivo multimedia para este evento.</span>
                @endif
            </div>

            <!-- Botones de Acción Inferiores -->
            <div class="flex justify-end space-x-3 pt-2">
                <a href="{{ route('calendar.edit', $calendar->id_calendar) }}" class="bg-[#1C1C1E] dark:bg-[#F0F1F2] text-[#F0F1F2] dark:text-[#1C1C1E] hover:opacity-80 px-4 py-2 rounded-full text-sm font-semibold transition shadow">
                    Editar publicación
                </a>
                <form action="{{ route('calendar.destroy', $calendar->id_calendar) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este evento?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded-full text-sm font-semibold transition border border-red-700 shadow">
                        Eliminar
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection