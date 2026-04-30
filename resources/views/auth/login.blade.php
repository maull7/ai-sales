@extends('layouts.marketing')

@section('title', 'Login | Sales AI')

@section('content')
    <section class="section-shell flex min-h-[calc(100vh-81px)] items-center py-16">
        <div class="mx-auto w-full max-w-md">
            <x-ui.card class="p-8">
                <x-ui.section-heading
                    eyebrow="Welcome back"
                    title="Masuk ke workspace funnel Anda"
                    description="Kelola funnel premium, pantau lead, dan tingkatkan conversion rate dari satu dashboard."
                />

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf
                    <x-ui.input label="Email" name="email" type="email" :value="old('email')" required autofocus />
                    <x-ui.input label="Password" name="password" type="password" required />

                    <label class="app-text flex items-center gap-3 text-sm">
                        <input type="checkbox" name="remember" class="app-border rounded bg-transparent text-red-700 focus:ring-red-700">
                        Remember me
                    </label>

                    <x-ui.button type="submit" class="w-full">Login</x-ui.button>
                </form>

                <p class="app-muted mt-6 text-sm">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-medium text-red-400 hover:text-red-300">Daftar sekarang</a>
                </p>
            </x-ui.card>
        </div>
    </section>
@endsection
