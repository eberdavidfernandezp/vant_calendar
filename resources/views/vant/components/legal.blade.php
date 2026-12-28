<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $titulo }} | VANT</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#F0F1F2] text-[#1C1C1E]">
<main class="max-w-3xl mx-auto px-5 py-10 space-y-5">
  <div class="flex justify-between items-center"><a href="{{ $volver }}" class="inline-flex items-center gap-2 text-xs text-[#6E6E73] hover:text-[#1C1C1E] transition-colors duration-200">← Volver</a><a href="{{ route('vant.home') }}" class="font-semibold text-xl">VANT</a></div>
  <h1 class="text-3xl font-semibold w-fit border-t-2 border-current pt-2">{{ $titulo }}</h1>
  @foreach ($secciones as $encabezado => $texto)
    <section class="bg-white border border-[#BFC0C0]/40 rounded-2xl p-6"><h2 class="font-medium mb-2">{{ $encabezado }}</h2><p class="text-sm leading-relaxed">{{ $texto }}</p></section>
  @endforeach
</main>
</body>
</html>
