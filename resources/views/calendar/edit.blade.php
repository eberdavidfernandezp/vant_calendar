@extends('layouts.app')

@section('title', 'Editar Publicación - Vant Calendar')

@section('content')
    <div class="max-w-3xl mx-auto">
        @include('calendar.components.flash')

        <div class="mb-4">
    <h1 class="text-3xl font-medium">Editar publicación</h1>
    <p class="mt-1 text-sm text-[#6E6E73] dark:text-[#6E6E73] dark:text-[#BFC0C0]">Modifica los detalles del contenido programado</p>
</div>

        <form action="{{ route('calendar.update', $calendar->id_calendar) }}" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] shadow-sm p-6 space-y-5">
            @csrf
            @method('PUT')

            <!-- Fecha y Hora -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Fecha de publicación</label>
                    @php
                        $fechaActual = isset($calendar->date) ? $calendar->date->year . '-' . str_pad($calendar->date->month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($calendar->date->day, 2, '0', STR_PAD_LEFT) : '';
                    @endphp
                    <input type="date" name="fecha" value="{{ $fechaActual }}" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Hora (24 h)</label>
                    <input type="time" name="hora" value="{{ $calendar->date->hour ?? '' }}" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none">
                </div>
            </div>

            <!-- Red Social, Tipo y Recurso -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Red social</label>
                    @php
                        $rs = $calendar->socialMedia;
                        $currentSocial = $rs ? ($rs->instagram ? 'Instagram' : ($rs->tiktok ? 'TikTok' : ($rs->x ? 'X' : ($rs->linkedin ? 'LinkedIn' : 'Facebook')))) : '';
                    @endphp
                    <select name="red_social" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none">
                        <option value="Instagram" {{ $currentSocial == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="TikTok" {{ $currentSocial == 'TikTok' ? 'selected' : '' }}>TikTok</option>
                        <option value="X" {{ $currentSocial == 'X' ? 'selected' : '' }}>X (Twitter)</option>
                        <option value="LinkedIn" {{ $currentSocial == 'LinkedIn' ? 'selected' : '' }}>LinkedIn</option>
                        <option value="Facebook" {{ $currentSocial == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Tipo de contenido</label>
                    @php
                        $ct = $calendar->contentType;
                        $currentType = $ct ? ($ct->community ? 'Community' : ($ct->marketing ? 'Marketing' : 'Institutional')) : '';
                    @endphp
                    <select name="tipo_contenido" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none">
                        <option value="Community" {{ $currentType == 'Community' ? 'selected' : '' }}>Community</option>
                        <option value="Marketing" {{ $currentType == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                        <option value="Institutional" {{ $currentType == 'Institutional' ? 'selected' : '' }}>Institutional</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Recurso (formato)</label>
                    @php
                        $mr = $calendar->mediaResource;
                        $currentResource = $mr ? ($mr->reel ? 'Reel' : ($mr->carrusel ? 'Carrusel' : ($mr->static_post ? 'Post Estático' : 'Storie'))) : '';
                    @endphp
                    <select id="recursoSelect" name="recurso" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none">
                        <option value="Reel" {{ $currentResource == 'Reel' ? 'selected' : '' }}>Reel</option>
                        <option value="Carrusel" {{ $currentResource == 'Carrusel' ? 'selected' : '' }}>Carrusel</option>
                        <option value="Post Estático" {{ $currentResource == 'Post Estático' ? 'selected' : '' }}>Post estático</option>
                        <option value="Storie" {{ $currentResource == 'Storie' ? 'selected' : '' }}>Storie</option>
                    </select>
                </div>
            </div>

            <!-- Feed / Ubicación -->
            <div>
                <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Feed / Ubicación</label>
                <textarea name="feed" rows="2" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none">{{ $calendar->feed->feed_txt ?? '' }}</textarea>
            </div>

            <!-- Llamado a la acción (CTA) -->
            <div>
                <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Llamado a la acción (CTA)</label>
                <input type="text" name="cta" value="{{ $calendar->cta->cta_txt ?? '' }}" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none">
            </div>

            <!-- Copy -->
            <div>
                <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Copy (texto de la publicación)</label>
                <textarea name="copy" rows="4" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none">{{ $calendar->copyRecord->copy ?? '' }}</textarea>
            </div>

            <!-- Mockup Opcional -->
            @include('calendar.components.media_input', ['hint' => 'Dejar en blanco para conservar el actual'])

            <button type="submit" class="w-full bg-[#1C1C1E] dark:bg-[#F0F1F2] text-[#F0F1F2] dark:text-[#1C1C1E] hover:opacity-80 font-medium py-3 px-4 rounded-full transition duration-200 shadow">
                Actualizar registro
            </button>
        </form>
    </div>
@endsection