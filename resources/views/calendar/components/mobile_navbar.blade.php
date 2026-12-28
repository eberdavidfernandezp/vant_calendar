<div>
  <button id="vantCalendarOpenMenuBtn" type="button" aria-label="Menú" aria-expanded="false" class="w-10 h-10 rounded-lg border border-[#6E6E73]/50 shadow-md bg-white dark:bg-[#2C2C2E] text-[#1C1C1E] dark:text-[#F0F1F2] text-xl hover:text-[#5A738E] hover:scale-105 transition">☰</button>
  <div id="vcOverlay" style="display:none" class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm"></div>
  <aside id="vantCalendarMobileDrawer" inert style="transform:translateX(100%);transition:transform .3s cubic-bezier(0.16,1,0.3,1)" class="fixed top-0 right-0 bottom-0 z-50 w-72 bg-[#1C1C1E] text-[#F0F1F2] p-6 space-y-2">
    <button type="button" data-close class="block ml-auto text-xl" aria-label="Cerrar">✕</button>
    @foreach (['calendar.dashboard'=>'Dashboard','calendar.index'=>'Lista de Contenidos','calendar.board'=>'Tablero Mensual','calendar.create'=>'Registrar Contenido','vant.home'=>'← Volver a VANT Web'] as $ruta => $texto)
      <a href="{{ route($ruta === 'calendar.dashboard' ? 'dashboard' : $ruta) }}" class="block rounded-lg p-3 {{ $ruta === 'calendar.create' ? 'bg-[#5A738E] font-medium' : 'hover:bg-[#2C2C2E]' }}">{{ $texto }}</a>
    @endforeach
    @can('manage-portfolio')<a href="{{ route('admin.portfolio.index') }}" class="block rounded-lg p-3">Gestionar Portfolio</a>@endcan
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="p-3 text-[#BFC0C0]">Cerrar sesión</button></form>
  </aside>
</div>
<script>
(() => {
  const btn = document.getElementById('vantCalendarOpenMenuBtn'), d = document.getElementById('vantCalendarMobileDrawer'), o = document.getElementById('vcOverlay');
  document.body.append(o, d);
  const set = open => { d.style.transform = open ? 'none' : 'translateX(100%)'; o.style.display = open ? 'block' : 'none'; d.inert = !open; btn.textContent = open ? '✕' : '☰'; btn.setAttribute('aria-expanded', open); };
  btn.onclick = () => set(true); o.onclick = () => set(false); d.querySelector('[data-close]').onclick = () => set(false);
  addEventListener('keydown', e => e.key === 'Escape' && set(false));
  let x = 0;
  d.addEventListener('touchstart', e => x = e.touches[0].clientX, {passive: true});
  d.addEventListener('touchend', e => e.changedTouches[0].clientX - x > 60 && set(false));
})();
</script>
