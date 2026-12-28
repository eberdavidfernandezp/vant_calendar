<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Contacto | VANT</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#F0F1F2] text-[#1C1C1E]">
<main class="max-w-xl mx-auto px-5 py-10 space-y-5">
  <div class="flex justify-between items-center"><a href="{{ route('vant.home') }}" class="inline-flex items-center gap-2 text-xs text-[#6E6E73] hover:text-[#1C1C1E]">← Volver</a><span class="font-semibold text-xl">VANT</span></div>
  <h1 class="text-3xl font-semibold w-fit border-t-2 border-current pt-2">Contacto</h1>
  @foreach ([
    ['https://instagram.com/vantvzla', 'Instagram', '@vantvzla', 'M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4zm5 5a4 4 0 100 8 4 4 0 000-8zm5-1h.01'],
    ['https://wa.me/584120770039', 'WhatsApp', '+58 412 077 0039', 'M3 21l1.5-5A8.5 8.5 0 1112 20.5a9 9 0 01-4-1L3 21z'],
    ['mailto:eberdfp@gmail.com', 'Correo', 'eberdfp@gmail.com', 'M3 6h18v12H3V6zm0 0l9 7 9-7'],
  ] as [$url, $canal, $dato, $icono])
    <a href="{{ $url }}" class="flex items-center gap-4 bg-white border border-[#BFC0C0] rounded-2xl p-5 hover:border-[#5A738E]">
      <svg class="w-6 h-6 text-[#5A738E]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="{{ $icono }}"/></svg>
      <span><b class="block">{{ $canal }}</b><span class="text-sm text-[#6E6E73]">{{ $dato }}</span></span>
    </a>
  @endforeach
  <a href="{{ route('vant.chat') }}" class="block text-center bg-[#1C1C1E] hover:bg-[#5A738E] text-[#F0F1F2] rounded-lg py-3 font-medium">Iniciar solicitud / Cotizar</a>
  <p class="text-sm text-[#6E6E73] text-center">Operamos desde Mérida, Venezuela.</p>
</main>
</body>
</html>
