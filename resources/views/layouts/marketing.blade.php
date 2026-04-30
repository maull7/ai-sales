<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', config('app.name', 'Sales AI'))</title>
        <meta name="description" content="@yield('description', 'Build high-converting funnels, capture leads, and scale revenue from one premium dashboard.')">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
        <script>
            (() => {
                const theme = localStorage.getItem('theme') ?? 'dark';
                document.documentElement.setAttribute('data-theme', theme);
            })();
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body x-data="themeStore()" x-init="init()" class="min-h-screen">
        @php
            $publicMode = trim($__env->yieldContent('public_mode')) === '1';
        @endphp
        <div class="bg-grid-premium min-h-screen">
            <x-layout.navbar :public-mode="$publicMode" />
            @yield('content')
        </div>
    </body>
</html>
