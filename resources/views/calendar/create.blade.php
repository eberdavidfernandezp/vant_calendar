@extends('layouts.app')

@section('title', 'Crear Publicación - Vant Calendar')

@section('content')
    <div class="max-w-3xl mx-auto">
        @include('calendar.components.flash')

        <div class="mb-4">
    <h1 class="text-3xl font-medium">Registrar contenido</h1>
    <p class="mt-1 text-sm text-[#6E6E73] dark:text-[#6E6E73] dark:text-[#BFC0C0]">Añade una nueva publicación al calendario</p>
</div>

        <form action="{{ route('calendar.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] shadow-sm p-6 space-y-5">
            @csrf

            <!-- Fecha, Hora y Estado inicial -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Fecha de publicación</label>
                    <input type="date" name="fecha" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Hora (24 h)</label>
                    <input type="time" name="hora" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Estado inicial</label>
                    <select name="status" class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none text-sm">
                        <option value="en_proceso" selected>En proceso</option>
                        <option value="publicado">Publicado</option>
                    </select>
                </div>
            </div>

            <!-- Red Social, Tipo de contenido y Recurso -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Red social</label>
                    <select name="red_social" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none text-sm">
                        <option value="Instagram">Instagram</option>
                        <option value="TikTok">TikTok</option>
                        <option value="X">X (Twitter)</option>
                        <option value="LinkedIn">LinkedIn</option>
                        <option value="Facebook">Facebook</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Tipo de contenido</label>
                    <select name="tipo_contenido" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none text-sm">
                        <option value="Community">Community</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Institutional">Institutional</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Recurso (formato)</label>
                    <select id="recursoSelect" name="recurso" required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none text-sm">
                        <option value="Reel">Reel</option>
                        <option value="Carrusel">Carrusel</option>
                        <option value="Post Estático">Post estático</option>
                        <option value="Storie">Storie</option>
                    </select>
                </div>
            </div>

            <!-- Feed / Ubicación -->
            <div>
                <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Feed / Ubicación</label>
                <textarea rows="3" name="feed" placeholder="Ej. Feed Principal, Stories, Reel Destacado..." required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none text-sm placeholder-[#6E6E73]"></textarea>
            </div>
            
            <!-- Copy de la Publicación -->
            <div>
                <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Copy (texto de la publicación)</label>
                <textarea name="copy" rows="4" placeholder="Escribe aquí el texto del post..." required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none text-sm placeholder-[#6E6E73]"></textarea>
            </div>

            <!-- Llamado a la acción (CTA) -->
            <div>
                <label class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">Llamado a la acción (CTA)</label>
                <input type="text" name="cta" placeholder="Ej. ¡Comenta abajo!, Link en bio..." required class="w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-xl p-2.5 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none text-sm placeholder-[#6E6E73]">
            </div>

            <!-- Mockup Opcional con Vista Previa -->
            @include('calendar.components.media_input', ['hint' => 'Opcional: .mov, .mp4, .jpeg, .jpg, .png'])

            <button type="submit" class="w-full bg-[#1C1C1E] dark:bg-[#F0F1F2] text-[#F0F1F2] dark:text-[#1C1C1E] hover:opacity-80 font-medium py-3 px-4 rounded-full transition duration-200 shadow">
                Guardar registro
            </button>
        </form>
    </div>
@endsection
