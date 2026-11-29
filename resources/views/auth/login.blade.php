@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <main class="mx-auto grid min-h-[calc(100vh-10rem)] max-w-6xl items-center gap-12 px-5 py-12 sm:px-8 lg:grid-cols-[1fr_0.85fr]">
        <section class="hidden lg:block">
            <p class="vl-online mb-4 inline-flex">
                <span></span>
                Ruang belajar sains
            </p>
            <h1 class="max-w-xl font-['Newsreader'] text-5xl font-semibold leading-[1.08] tracking-tight text-[#132a2e]">Lanjutkan rasa ingin tahumu.</h1>
            <p class="mt-5 max-w-lg text-lg leading-8 text-[#24474d]">Masuk untuk melihat praktikum, mencatat pengamatan, dan melanjutkan progres belajarmu.</p>
            <div class="mt-10 flex items-center gap-3 text-sm font-semibold text-[#24474d]">
                <span class="vl-stat-icon blue !size-10"><x-vl-subject-icon subject="physics" class="size-5" /></span>
                Fisika
                <span class="mx-1 text-[#8da6a2]">/</span>
                <span class="vl-stat-icon sand !size-10"><x-vl-subject-icon subject="chemistry" class="size-5" /></span>
                Kimia
                <span class="mx-1 text-[#8da6a2]">/</span>
                <span class="vl-stat-icon mint !size-10"><x-vl-subject-icon subject="biology" class="size-5" /></span>
                Biologi
            </div>
        </section>

        <section class="vl-glass mx-auto w-full max-w-md p-7 sm:p-9">
            <div class="mb-8">
                <p class="text-sm font-bold text-[#2c7e6d]">Selamat datang kembali</p>
                <h2 class="mt-2 font-['Newsreader'] text-3xl font-semibold tracking-tight text-[#132a2e]">Masuk ke akun</h2>
                <p class="mt-2 text-sm leading-6 text-[#5a7475]">Gunakan email dan password yang terdaftar.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#24474d]">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                        class="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                        placeholder="nama@email.com" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')
                        <p id="email-error" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#24474d]">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                        placeholder="Masukkan password">
                </div>
                <label for="remember" class="flex items-center gap-2 text-sm text-[#5a7475]">
                    <input id="remember" name="remember" type="checkbox" value="1" class="size-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    Ingat saya di perangkat ini
                </label>
                <button type="submit" class="vl-button vl-button-primary vl-full !py-3.5 !text-sm">
                    Masuk
                    <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="M4.5 10h11m-4.5-4.5L15.5 10 11 14.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>
            <p class="mt-7 text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">Daftar sebagai siswa</a></p>
        </section>
    </main>
@endsection
