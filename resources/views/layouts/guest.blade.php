<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>VANT · Acceso</title>
<script src="https://cdn.tailwindcss.com"></script><link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
<style>body{font-family:Outfit,sans-serif}@keyframes in{from{opacity:0;transform:translateY(12px)}}.in{animation:in .4s ease both}</style></head>
<body class="bg-[#F0F1F2] min-h-screen flex flex-col justify-between text-[#1C1C1E]">
<main class="flex-1 flex items-center justify-center px-4 py-10">
  <div class="in w-full max-w-md bg-white border border-[#BFC0C0] rounded-2xl p-8 shadow-xl">
    <a href="{{ route('vant.home') }}" class="block text-center mb-6"><span class="text-4xl font-black tracking-tight">VANT</span><span class="block font-mono text-[11px] text-[#6E6E73]">// SISTEMA PRIVADO · VANT</span></a>
    {{ $slot }}
  </div>
</main>
<footer class="text-center text-[11px] font-mono text-[#6E6E73] py-4 border-t border-[#BFC0C0]/50">VANT | VENEZUELA</footer>
<script>
document.querySelectorAll('[data-eye]').forEach(b => b.onclick = () => { const i = b.previousElementSibling; i.type = i.type === 'password' ? 'text' : 'password'; b.setAttribute('aria-pressed', i.type === 'text'); });
</script>
</body>
</html>
