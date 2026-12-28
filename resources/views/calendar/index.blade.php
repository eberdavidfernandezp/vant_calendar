@extends('layouts.app')

@section('title', 'Lista de Contenidos - Vant Calendar')

@section('content')
        <div class="mb-4">
    <h1 class="text-3xl font-medium">Lista de contenidos</h1>
    <p class="mt-1 text-sm text-[#6E6E73] dark:text-[#6E6E73] dark:text-[#BFC0C0]">Tus publicaciones por fecha y hora</p>
</div>

<form method="GET" action="{{ route('calendar.index') }}" class="flex flex-wrap items-center gap-2 mb-4">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por copy, CTA o feed..." aria-label="Buscar" class="flex-1 min-w-[14rem] bg-white dark:bg-[#2C2C2E] text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-full px-4 py-1.5 text-sm focus:border-[#5A738E] focus:outline-none placeholder-[#6E6E73]">
                            
                            <!-- Filtro por Estado -->
                            <select name="status" onchange="this.form.submit()" class="bg-white dark:bg-[#2C2C2E] text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-full pl-4 pr-9 py-1.5 text-sm focus:border-[#5A738E] focus:outline-none">
                                <option value="">Estado: Todos</option>
                                <option value="publicado" {{ request('status') == 'publicado' ? 'selected' : '' }}>Publicado</option>
                                <option value="en_proceso" {{ request('status') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                            </select>

                            <select name="sort" onchange="this.form.submit()" class="bg-white dark:bg-[#2C2C2E] text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-full pl-4 pr-9 py-1.5 text-sm focus:border-[#5A738E] focus:outline-none">
                                <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Próximos</option>
                                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Recientes</option>
                            </select>

                            @if(request('search') || request('sort') || request('status'))
                                <a href="{{ route('calendar.index') }}" class="bg-[#6E6E73] hover:bg-[#BFC0C0] text-[#1C1C1E] font-medium px-2 py-1.5 rounded-full text-xs transition" aria-label="Quitar filtros">
                                    X
                                </a>
                            @endif
                        </form>

        @include('calendar.components.flash')

        <!-- Tabla de Contenidos Optimizada -->
        <div class="rounded-2xl border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] shadow-sm p-4 md:p-6">
            <h2 class="text-lg md:text-xl font-semibold mb-4 text-[#1C1C1E] dark:text-[#F0F1F2]">Programación de publicaciones</h2>
            
            <div class="overflow-x-auto -mx-4 md:mx-0">
                <div class="inline-block min-w-full align-middle px-4 md:px-0">
                    <table class="min-w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#BFC0C0] dark:border-[#6E6E73] text-[#1C1C1E] dark:text-[#F0F1F2] text-xs md:text-sm">
                                <th class="py-3 px-2">Fecha y hora</th>
                                <th class="py-3 px-2">Red social</th>
                                <th class="py-3 px-2 hidden lg:table-cell">Feed</th>
                                <th class="py-3 px-2 hidden lg:table-cell">Recurso</th>
                                <th class="py-3 px-2 max-w-xs">Copy</th>
                                <th class="py-3 px-2 hidden md:table-cell">CTA</th>
                                <th class="py-3 px-2">Mockup</th>
                                <th class="py-3 px-2">Estado</th>
                                <th class="py-3 px-2 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#6E6E73]/40">
                            @forelse($records as $record)
                                <tr onclick="navigateToDetail(event, '{{ route('calendar.show', $record->id_calendar) }}')" 
                                    class="hover:bg-[#6E6E73]/20 cursor-pointer text-xs md:text-sm transition duration-150">
                                    
                                    <!-- Fecha con Día de la Semana y Hora -->
                                    <td class="py-3 px-2 text-[#1C1C1E] dark:text-[#F0F1F2] font-medium whitespace-nowrap">
                                        @if(isset($record->date))
                                            @php
                                                try {
                                                    $dateObj = \Carbon\Carbon::create($record->date->year, $record->date->month, $record->date->day);
                                                    $dateObj->setLocale('es');
                                                    $formattedDate = ucfirst($dateObj->isoFormat('ddd, D/MM/YYYY'));
                                                } catch (\Exception $e) {
                                                    $formattedDate = $record->date->day . '/' . $record->date->month . '/' . $record->date->year;
                                                }
                                            @endphp
                                            <span class="text-[#1C1C1E] dark:text-[#F0F1F2] font-semibold">{{ $formattedDate }}</span>
                                        @else
                                            <span class="text-[#6E6E73] dark:text-[#BFC0C0]">Sin dato</span>
                                        @endif
                                        <span class="block text-[10px] md:text-xs text-[#6E6E73] dark:text-[#BFC0C0]">{{ $record->date->hour ?? '' }}</span>
                                    </td>

                                    <!-- Red Social con Colores Distintivos -->
                                    <td class="py-3 px-2 whitespace-nowrap">
                                        @php
                                            $badgeClasses = 'bg-gray-700 text-gray-300';
                                            $socialName = 'Sin dato';
                                            if ($record->socialMedia) {
                                                if ($record->socialMedia->instagram) { $socialName = 'Instagram'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                                                elseif ($record->socialMedia->tiktok) { $socialName = 'TikTok'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                                                elseif ($record->socialMedia->x) { $socialName = 'X'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                                                elseif ($record->socialMedia->linkedin) { $socialName = 'LinkedIn'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                                                elseif ($record->socialMedia->facebook) { $socialName = 'Facebook'; $badgeClasses = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                                            }
                                        @endphp
                                        <span class="{{ $badgeClasses }} py-0.5 px-2.5 rounded-full text-[10px] md:text-xs font-semibold">
                                            {{ $socialName }}
                                        </span>
                                    </td>

                                    <!-- Feed -->
                                    <td class="py-3 px-2 text-[#6E6E73] dark:text-[#BFC0C0] whitespace-normal break-words max-w-xs hidden lg:table-cell">
                                        {{ $record->feed->feed_txt ?? 'Sin dato' }}
                                    </td>

                                    <!-- Recurso -->
                                    <td class="py-3 px-2 text-[#6E6E73] dark:text-[#BFC0C0] whitespace-nowrap hidden lg:table-cell">
                                        @if($record->mediaResource)
                                            @if($record->mediaResource->reel) Reel 
                                            @elseif($record->mediaResource->carrusel) Carrusel 
                                            @elseif($record->mediaResource->static_post) Post Estático 
                                            @elseif($record->mediaResource->storie) Storie 
                                            @else General @endif
                                        @else
                                            Sin dato
                                        @endif
                                    </td>

                                    <!-- Copy -->
                                    <td class="py-3 px-2 text-[#1C1C1E] dark:text-[#F0F1F2] whitespace-normal break-words max-w-xs text-xs">
                                        {{ $record->copyRecord->copy ?? 'Sin dato' }}
                                    </td>

                                    <!-- CTA -->
                                    <td class="py-3 px-2 text-[#6E6E73] dark:text-[#BFC0C0] whitespace-normal break-words max-w-xs hidden md:table-cell">
                                        <span class="bg-[#6E6E73]/30 text-[#1C1C1E] dark:text-[#F0F1F2] px-2 py-0.5 rounded-full text-[10px] md:text-xs inline-block border border-[#BFC0C0] dark:border-[#6E6E73]">
                                            {{ $record->cta->cta_txt ?? 'Sin dato' }}
                                        </span>
                                    </td>

                                    <!-- Mockup (Miniatura) -->
                                    <td class="py-3 px-2 text-[#6E6E73] dark:text-[#BFC0C0] whitespace-nowrap">
                                        @if(!empty($record->mockup) && !empty(trim($record->mockup->mockup)))
                                            @php
                                                $filePath = $record->mockup->mockup;
                                                $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                            @endphp

                                            @if(in_array($extension, ['jpeg', 'jpg', 'png']))
                                                <a href="{{ asset($filePath) }}" target="_blank" title="Ver imagen completa" onclick="event.stopPropagation();">
                                                    <img src="{{ asset($filePath) }}" alt="Mockup" class="w-14 h-14 md:w-20 md:h-20 object-cover rounded-xl border border-[#BFC0C0] dark:border-[#6E6E73] hover:border-[#5A738E] transition shadow">
                                                </a>
                                            @elseif(in_array($extension, ['mp4', 'mov']))
                                                <a href="{{ asset($filePath) }}" target="_blank" title="Ver video" onclick="event.stopPropagation();">
                                                    <video src="{{ asset($filePath) }}" class="w-14 h-14 md:w-20 md:h-20 object-cover rounded-xl border border-[#BFC0C0] dark:border-[#6E6E73] hover:border-[#5A738E] transition shadow" muted></video>
                                                </a>
                                            @else
                                                <a href="{{ asset($filePath) }}" target="_blank" class="text-[#1C1C1E] dark:text-[#F0F1F2] hover:underline text-xs" onclick="event.stopPropagation();">
                                                    Archivo
                                                </a>
                                            @endif
                                        @else
                                            <span class="text-[#6E6E73] text-[10px] md:text-xs">Sin archivo</span>
                                        @endif
                                    </td>

                                    <!-- Estado Interactivo -->
                                    <td class="py-3 px-2 whitespace-nowrap" onclick="event.stopPropagation();">
                                        <form action="{{ route('calendar.toggleStatus', $record->id_calendar) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="Haz clic para alternar el estado" class="focus:outline-none transition-opacity hover:opacity-80">
                                                @if($record->status === 'publicado')
                                                    <span class="border bg-emerald-100 border-transparent text-emerald-800 dark:bg-emerald-950/80 dark:border-emerald-500/60 dark:text-emerald-200 py-1 px-2.5 rounded-full text-[10px] md:text-xs font-semibold inline-flex items-center gap-1 cursor-pointer">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span> Publicado 
                                                    </span>
                                                @else
                                                    <span class="border border-transparent bg-[#5A738E]/15 text-[#3F5368] dark:bg-amber-950/80 dark:border-amber-500/60 dark:text-amber-200 py-1 px-2.5 rounded-full text-[10px] md:text-xs font-semibold inline-flex items-center gap-1 cursor-pointer">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span> En proceso 
                                                    </span>
                                                @endif
                                            </button>
                                        </form>
                                        @if($record->ig_publish_status === 'published')
                                            <span class="block w-fit mt-1 border rounded-full px-1.5 py-0.5 text-[10px] bg-emerald-100 border-transparent text-emerald-800 dark:bg-emerald-950/80 dark:border-emerald-500/60 dark:text-emerald-200" title="Publicado automáticamente en Instagram">Instagram publicado</span>
                                        @elseif($record->ig_publish_status === 'processing')
                                            <span class="block w-fit mt-1 border rounded-full px-1.5 py-0.5 text-[10px] bg-[#5A738E]/15 text-[#3F5368] border-transparent dark:bg-amber-950/80 dark:border-amber-500/60 dark:text-amber-200">Publicando en Instagram…</span>
                                        @elseif($record->ig_publish_status === 'failed')
                                            <span class="block w-fit mt-1 border rounded-full px-1.5 py-0.5 text-[10px] bg-red-100 border-transparent text-red-800 dark:bg-red-950/80 dark:border-red-500/60 dark:text-red-200 cursor-help" tabindex="0" title="{{ $record->ig_error_message }}">Error de Instagram</span>
                                        @endif
                                    </td>

                                    <!-- Acciones (Menú de tres puntos) -->
                                    <td class="py-3 px-2 text-center whitespace-nowrap relative" onclick="event.stopPropagation();">
                                        <div class="relative inline-block text-left">
                                            <button onclick="toggleDropdown(event, 'menu-{{ $record->id_calendar }}')" class="text-[#1C1C1E] dark:text-[#F0F1F2] hover:text-[#5A738E] focus:outline-none p-1.5 md:p-2 rounded-full hover:bg-[#6E6E73]/40 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1C1C1E] dark:text-[#F0F1F2]" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                                </svg>
                                            </button>

                                            <div id="menu-{{ $record->id_calendar }}" class="dropdown-menu hidden absolute right-0 mt-2 w-36 rounded-xl shadow-lg bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] ring-1 ring-black ring-opacity-5 z-50 divide-y divide-[#6E6E73]">
                                                <div class="py-1">
                                                    <a href="{{ route('calendar.show', $record->id_calendar) }}" class="block px-4 py-2 text-xs text-[#1C1C1E] dark:text-[#F0F1F2] hover:bg-[#5A738E]/30 text-left">
                                                        Ver detalles
                                                    </a>
                                                </div>
                                                <div class="py-1">
                                                    <a href="{{ route('calendar.edit', $record->id_calendar) }}" class="block px-4 py-2 text-xs text-[#1C1C1E] dark:text-[#F0F1F2] hover:bg-[#5A738E]/30 text-left">
                                                        Editar
                                                    </a>
                                                </div>
                                                <div class="py-1">
                                                    <form action="{{ route('calendar.destroy', $record->id_calendar) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este evento?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="w-full text-left px-4 py-2 text-xs text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40">
                                                            Eliminar
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-8 text-center text-[#6E6E73] dark:text-[#BFC0C0] text-sm">
                                        No hay publicaciones con esos filtros
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
@endsection

@push('scripts')
    <script>
        function navigateToDetail(event, url) {
            window.location.href = url;
        }

        function toggleDropdown(event, menuId) {
            event.stopPropagation();
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                if (menu.id !== menuId) {
                    menu.classList.add('hidden');
                }
            });
            const menu = document.getElementById(menuId);
            menu.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            if (!e.target.closest('button')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.add('hidden');
                });
            }
        });
    </script>
@endpush