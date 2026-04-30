@extends('layouts.marketing')

@section('title', 'Register | Sales AI')

@section('content')
    <section class="section-shell flex min-h-[calc(100vh-81px)] items-center py-16">
        <div class="mx-auto w-full max-w-md">
            <x-ui.card class="p-8">
                <x-ui.section-heading
                    eyebrow="Start free"
                    title="Buat akun dan mulai membangun funnel"
                    description="Gunakan workspace premium untuk membuat funnel yang modern dan conversion-focused."
                />

                <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
                    @csrf
                    <x-ui.input label="Nama" name="name" :value="old('name')" required autofocus />
                    <x-ui.input label="Email" name="email" type="email" :value="old('email')" required />
                    <x-ui.input label="Password" name="password" type="password" required />
                    <x-ui.input label="Konfirmasi Password" name="password_confirmation" type="password" required />

                    <x-ui.button type="submit" class="w-full">Create account</x-ui.button>
                </form>

                <p class="app-muted mt-6 text-sm">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium text-red-400 hover:text-red-300">Login</a>
                </p>
            </x-ui.card>
        </div>
    </section>
@endsection
