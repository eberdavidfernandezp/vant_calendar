<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ 
          darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) 
      }"
      x-init="$watch('darkMode', val => { localStorage.setItem('theme', val ? 'dark' : 'light'); });"
      :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Vant Calendar')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Alata&family=League+Spartan:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="shortcut icon" href="{{ asset('images/vant_logo.png') }}" type="image/x-icon">

        <!-- Scripts & Styles (Vite / Tailwind) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Outfit', 'League Spartan', 'Alata', sans-serif;
            }
        </style>
    </head>
    <body class="bg-gray-100 dark:bg-[#121212] text-gray-900 dark:text-[#F0F1F2] antialiased min-h-screen flex flex-col selection:bg-[#5A738E] selection:text-white transition-colors duration-300">
        
        <!-- Barra de Navegación -->
        @include('layouts.navigation')

        <!-- Contenido Principal Dinámico -->
        <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </main>

        <!-- Footer Copyright -->
        <footer class="bg-white dark:bg-[#1C1C1E] border-t border-gray-200 dark:border-[#6E6E73]/30 py-6 mt-12 text-center text-xs text-gray-500 dark:text-[#BFC0C0] transition-colors duration-300">
            <p>&copy; {{ date('Y') }} VANT CALENDAR. by Eber Fernandez. Todos los derechos reservados.</p>
        </footer>

        @stack('scripts')
    </body>
</html>