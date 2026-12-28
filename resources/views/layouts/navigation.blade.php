<style>
  @media (hover: hover) {
    .vc-theme { width: 0; opacity: 0; transform: translateX(.5rem); overflow: hidden; pointer-events: none; transition: opacity .2s ease-out, transform .2s ease-out; }
    .group:hover .vc-theme, .group:focus-within .vc-theme { width: 2.5rem; opacity: 1; transform: none; pointer-events: auto; }
  }
</style>
<nav class="bg-white dark:bg-[#1C1C1E] border-b border-gray-200 dark:border-[#6E6E73]/30">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center gap-6">
    <a href="{{ route('dashboard') }}" class="font-semibold text-[#1C1C1E] dark:text-[#F0F1F2]">VANT</a>
    <div class="hidden md:flex gap-6 text-sm text-gray-700 dark:text-[#F0F1F2]">
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'border-b-2 border-[#5A738E]' : '' }}">Dashboard</a>
      @can('manage-portfolio')<a href="{{ route('admin.portfolio.index') }}" class="{{ request()->routeIs('admin.portfolio.*') ? 'border-b-2 border-[#5A738E]' : '' }}">Gestionar Portfolio</a>@endcan
    </div>
    <div class="ml-auto flex items-center gap-3">
      <div class="group flex items-center gap-2">
        <button type="button" @click="darkMode = !darkMode" aria-label="Cambiar tema" class="vc-theme h-10 w-10 shrink-0 rounded-lg bg-gray-100 dark:bg-[#2C2C2E]"><svg x-show="darkMode" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto text-[#1C1C1E] dark:text-[#F0F1F2]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg><svg x-show="!darkMode" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto text-[#1C1C1E] dark:text-[#F0F1F2]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg></button>
        @include('calendar.components.mobile_navbar')
      </div>
      <span class="hidden sm:inline text-sm text-gray-700 dark:text-[#F0F1F2] max-w-[10rem] truncate">{{ Auth::user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" title="Cerrar sesión" aria-label="Cerrar sesión" class="inline-flex items-center justify-center p-2 rounded-lg border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 text-[#6E6E73] dark:text-[#BFC0C0] hover:text-red-600 hover:border-red-400/60 dark:hover:text-red-400 transition-colors duration-200"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg></button></form>
    </div>
  </div>
</nav>
