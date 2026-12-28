@php
    $user = auth()->user()->name ?? 'VANT';
    $card = 'rounded-2xl border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] shadow-sm transition-colors duration-300';
    $muted = 'text-[#6E6E73] dark:text-[#BFC0C0]';
    $pill = 'whitespace-nowrap rounded-full px-4 py-1.5 text-sm transition-colors';
    $active = 'bg-[#1C1C1E] text-[#F0F1F2] dark:bg-[#F0F1F2] dark:text-[#1C1C1E]';
    $primary = 'rounded-full px-4 py-2 text-sm font-medium transition-opacity hover:opacity-80 '.$active;
    $iconBtn = 'grid h-10 w-10 shrink-0 place-items-center rounded-full transition-colors hover:bg-[#F0F1F2] dark:hover:bg-[#1C1C1E]';
    $isDash = request()->routeIs('dashboard');
    $isBoard = request()->routeIs('calendar.board');
    $isList = request()->routeIs('calendar.index', 'calendar.show', 'calendar.edit');
    $isFolio = request()->routeIs('admin.portfolio.*');

    // [título, url, activo]
    $nav = [['Overview', route('dashboard'), $isDash], ['Tablero', route('calendar.board'), $isBoard], ['Lista', route('calendar.index'), $isList]];
    // [título, url, activo, trazo del icono]
    $side = [
        ['Dashboard', route('dashboard'), $isDash, 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
        ['Tablero Mensual', route('calendar.board'), $isBoard, 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4'],
        ['Lista CRUD', route('calendar.index'), $isList, 'M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01'],
        ['Crear Contenido', route('calendar.create'), request()->routeIs('calendar.create'), 'M12 5v14M5 12h14'],
    ];
    $footSide = [['Volver a VANT Web', route('vant.home'), false, 'M10 6l-6 6 6 6M4 12h16']];
    if (auth()->user()->can('manage-portfolio')) {
        $nav[] = ['Portfolio', route('admin.portfolio.index'), $isFolio];
        $side[] = ['Gestionar Portfolio', route('admin.portfolio.index'), $isFolio, 'M4 8h16v12H4zM9 8V5h6v3'];
    }
@endphp
<!DOCTYPE html>
<html lang="es" x-data="{ darkMode: document.documentElement.classList.contains('dark') }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Vant Calendar')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Aplica el tema antes de pintar para evitar parpadeo --}}
    <script>
        (() => {
            const t = localStorage.getItem('theme');
            document.documentElement.classList.toggle('dark', t ? t === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/vant_logo.png') }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F0F1F2] dark:bg-[#1C1C1E] text-[#1C1C1E] dark:text-[#F0F1F2] font-sans antialiased transition-colors duration-300">
<div class="mx-auto max-w-[1440px] p-3 md:p-6 space-y-6">

    {{-- Top bar --}}
    <header class="flex flex-wrap items-center gap-3">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-semibold">
            <span class="border-t-2 border-current pt-1 text-lg leading-none tracking-wide">VANT</span>
        </a>

        <nav aria-label="Principal" class="order-last xl:order-none w-full xl:w-auto xl:mx-auto flex gap-1 overflow-x-auto rounded-full p-1.5 border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] shadow-sm">
            @foreach ($nav as [$label, $url, $on])
                <a href="{{ $url }}" @if($on) aria-current="page" @endif class="{{ $pill }} {{ $on ? $active : 'hover:bg-[#F0F1F2] dark:hover:bg-[#1C1C1E]' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('vant.home') }}" class="md:hidden {{ $pill }}">VANT Web</a>
        </nav>

        <div class="ml-auto xl:ml-0 flex flex-wrap items-center justify-end gap-2">
            @yield('topbar')
            <a href="{{ route('calendar.create') }}" class="{{ $primary }}">+ Registrar</a>
            <button type="button" aria-label="Cambiar tema" @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" class="{{ $iconBtn }} border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E]">
                <svg class="h-5 w-5 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            </button>
            <div class="flex items-center gap-2 rounded-full border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] py-1 pl-1 pr-3">
                <span class="grid h-8 w-8 place-items-center rounded-full bg-[#5A738E] text-sm font-medium text-[#F0F1F2]">{{ mb_strtoupper(mb_substr($user, 0, 1)) }}</span>
                <span class="hidden sm:inline max-w-[9rem] truncate text-sm">{{ $user }}</span>
                <form method="POST" action="{{ route('logout') }}" class="flex">
                    @csrf
                    <button type="submit" title="Cerrar sesión" aria-label="Cerrar sesión" class="{{ $muted }} hover:text-[#5A738E]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex gap-6">
        {{-- Sidebar delgado --}}
        <aside class="hidden md:flex w-14 shrink-0 flex-col items-center justify-between self-start sticky top-6 h-[calc(100vh-7rem)] max-h-[36rem] py-4 {{ $card }}">
            @foreach ([$side, $footSide] as $group)
                <div class="flex flex-col gap-2">
                    @foreach ($group as [$label, $url, $on, $path])
                        <a href="{{ $url }}" title="{{ $label }}" aria-label="{{ $label }}" class="{{ $iconBtn }} {{ $on ? '!bg-[#1C1C1E] text-[#F0F1F2] dark:!bg-[#F0F1F2] dark:text-[#1C1C1E]' : $muted }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </aside>

        <main class="min-w-0 flex-1 space-y-4">
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
