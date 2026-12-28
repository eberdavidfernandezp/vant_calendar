<div class="space-y-3">
    <label for="mockupInput" class="block text-sm font-medium text-[#6E6E73] dark:text-[#BFC0C0] mb-1">
        Mockup / Archivo Visual <span class="text-[#6E6E73] dark:text-[#BFC0C0] text-xs">({{ $hint }} · Carrusel: de 2 a 10 archivos, en orden de selección)</span>
    </label>
    @php($fileClasses = 'w-full bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded p-2 text-[#1C1C1E] dark:text-[#F0F1F2] focus:border-[#5A738E] focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#5A738E] file:text-white hover:file:bg-[#5A738E]/80 cursor-pointer text-sm')
    <input type="file" id="mockupInput" name="mockup" accept=".mov,.mp4,.jpeg,.jpg,.png" class="{{ $fileClasses }}">
    <input type="file" id="mockupFiles" name="mockup_files[]" multiple accept=".jpg,.jpeg,.png,.mp4,.mov" aria-label="Archivos del carrusel" class="{{ $fileClasses }} hidden" disabled>
    <div id="previewContainer" class="hidden flex-wrap gap-2 justify-center p-3 bg-white dark:bg-[#2C2C2E] border border-[#BFC0C0] dark:border-[#6E6E73] rounded-lg"></div>
</div>

{{-- Inline (sin @push) para que corra siempre junto a los inputs. --}}
<script>
    (() => {
        function initMediaInput() {
            const recurso = document.getElementById('recursoSelect') || document.querySelector('[name="recurso"]');
            const single = document.getElementById('mockupInput');
            const multiple = document.getElementById('mockupFiles');
            const preview = document.getElementById('previewContainer');

            let urls = [];

            function render() {
                urls.forEach(url => URL.revokeObjectURL(url));
                urls = [];
                const input = recurso.value === 'Carrusel' ? multiple : single;
                preview.replaceChildren(...Array.from(input.files, file => {
                    const video = file.type.startsWith('video/') || /\.(mov|mp4)$/i.test(file.name);
                    const el = document.createElement(video ? 'video' : 'img');
                    el.src = URL.createObjectURL(file);
                    urls.push(el.src);
                    el.className = 'rounded border border-[#BFC0C0] dark:border-[#6E6E73] object-cover ' + (input === multiple ? 'w-24 h-24' : 'max-h-56');
                    if (video) el.controls = true; else el.alt = file.name;
                    return el;
                }));
                preview.classList.toggle('hidden', !input.files.length);
                preview.classList.toggle('flex', input.files.length > 0);
            }

            function toggle() {
                const carousel = recurso.value === 'Carrusel';
                multiple.classList.toggle('hidden', !carousel);
                multiple.disabled = !carousel;
                single.classList.toggle('hidden', carousel);
                single.disabled = carousel;
                render();
            }

            recurso.addEventListener('change', toggle);
            single.addEventListener('change', render);
            multiple.addEventListener('change', render);
            toggle();
        }

        document.readyState === 'loading'
            ? document.addEventListener('DOMContentLoaded', initMediaInput)
            : initMediaInput();
    })();
</script>
