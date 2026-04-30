@props([
    'publicMode' => false,
])

<header
    x-data="{ open: false }"
    class="app-header sticky top-0 z-50 backdrop-blur"
>
    <div class="section-shell flex items-center justify-between py-4">

        {{-- Logo --}}
        <a href="{{ $publicMode ? 'javascript:void(0)' : route('home') }}" class="flex items-center gap-3">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-red-900 text-sm font-bold text-white">
                SA
            </span>
            <div>
                <p class="app-text text-sm font-semibold">Sales AI</p>
                <p class="app-muted text-xs uppercase tracking-[0.2em]">Funnel OS</p>
            </div>
        </a>

        {{-- Desktop nav --}}
        <nav class="hidden items-center gap-4 md:flex">
            @if (! $publicMode)
                <a href="#features" class="app-muted text-sm transition hover:opacity-80">Features</a>
                <a href="#pricing"  class="app-muted text-sm transition hover:opacity-80">Pricing</a>
            @endif

            <button type="button" @click="toggle()"
                class="app-chip rounded-full px-3 py-1 text-sm font-medium transition hover:opacity-85">
                <span x-show="theme === 'dark'">Light</span>
                <span x-show="theme === 'light'">Dark</span>
            </button>

            @if ($publicMode)
                <span class="app-chip rounded-full px-3 py-1 text-xs uppercase tracking-[0.2em]">
                    Published Funnel
                </span>
            @else
                @auth
                    <a href="{{ route('dashboard') }}"><x-ui.button variant="secondary">Dashboard</x-ui.button></a>
                @else
                    <a href="{{ route('login') }}"><x-ui.button variant="ghost">Login</x-ui.button></a>
                    <a href="{{ route('register') }}"><x-ui.button>Start Free</x-ui.button></a>
                @endauth
            @endif
        </nav>

        {{-- Mobile hamburger --}}
        <button
            type="button"
            @click="open = !open"
            class="app-chip inline-flex items-center justify-center rounded-xl border p-2 text-sm transition hover:opacity-80 md:hidden"
            :aria-expanded="open"
            aria-label="Toggle menu"
        >
            <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg x-show="open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    @if (! $publicMode)
        <div
        x-show="open"
        x-transition:enter="transition duration-150 ease-out"
        x-transition:enter-start="-translate-y-2 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition duration-100 ease-in"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="-translate-y-2 opacity-0"
        @click.outside="open = false"
        class="app-header border-t backdrop-blur md:hidden"
    >
        <div class="section-shell flex flex-col gap-1 py-4">
            <a href="#features" @click="open = false"
                class="app-text rounded-xl px-4 py-3 text-sm transition hover:bg-red-700/10">
                Features
            </a>
            <a href="#pricing" @click="open = false"
                class="app-text rounded-xl px-4 py-3 text-sm transition hover:bg-red-700/10">
                Pricing
            </a>

            <div class="app-border my-1 border-t"></div>

            <button type="button" @click="toggle()"
                class="app-text rounded-xl px-4 py-3 text-left text-sm transition hover:bg-red-700/10">
                <span x-show="theme === 'dark'">Switch to Light Mode</span>
                <span x-show="theme === 'light'">Switch to Dark Mode</span>
            </button>

            <div class="app-border my-1 border-t"></div>

            @auth
                <a href="{{ route('dashboard') }}" @click="open = false"
                    class="rounded-xl px-4 py-3 text-sm font-medium text-red-400 transition hover:bg-red-700/10">
                    Go to Dashboard →
                </a>
            @else
                <a href="{{ route('login') }}" @click="open = false"
                    class="app-text rounded-xl px-4 py-3 text-sm transition hover:bg-red-700/10">
                    Login
                </a>
                <a href="{{ route('register') }}" @click="open = false"
                    class="rounded-xl bg-red-700 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-red-600">
                    Start Free
                </a>
            @endauth
        </div>
        </div>
    @endif
</header>
