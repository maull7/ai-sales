<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', config('app.name', 'Sales AI'))</title>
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
        <div class="flex min-h-screen bg-grid-premium">
            <x-layout.sidebar />
            <div class="flex min-h-screen flex-1 flex-col">
                <header class="app-header backdrop-blur">
                    <div class="section-shell flex items-center justify-between py-5">
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-red-400">Sales AI Workspace</p>
                            <h1 class="app-text mt-2 text-2xl font-semibold">{{ $heading ?? 'Dashboard' }}</h1>
                        </div>
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="toggle()"
                                class="app-chip rounded-full px-3 py-1 text-sm font-medium transition hover:opacity-85"
                            >
                                <span x-show="theme === 'dark'">Light</span>
                                <span x-show="theme === 'light'">Dark</span>
                            </button>
                            <span class="app-chip hidden rounded-full px-3 py-1 text-sm sm:inline-flex">
                                {{ auth()->user()?->email }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-ui.button type="submit" variant="ghost">Logout</x-ui.button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="flex-1">
                    <div class="section-shell py-8">
                        @if (session('status'))
                            <div class="mb-6 rounded-2xl border border-red-800/50 bg-red-950/40 px-4 py-3 text-sm text-red-400">
                                {{ session('status') }}
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
