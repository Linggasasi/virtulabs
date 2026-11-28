@extends('layouts.guest')

@section('title', 'Daftar siswa')

@section('content')
    <main class="mx-auto grid min-h-[calc(100vh-10rem)] max-w-6xl items-center gap-12 px-5 py-12 sm:px-8 lg:grid-cols-[1fr_0.85fr]">
        <section class="hidden lg:block">
            <p class="vl-online mb-4 inline-flex">
                <span></span>
                Mulai eksplorasi
            </p>
            <h1 class="max-w-xl font-['Newsreader'] text-5xl font-semibold leading-[1.08] tracking-tight text-[#132a2e]">Sains lebih seru saat kamu ikut mencoba.</h1>
            <p class="mt-5 max-w-lg text-lg leading-8 text-[#24474d]">Buat akun siswa untuk menjelajahi laboratorium, menyimpan hasil praktikum, dan memantau perjalanan belajarmu.</p>
            <div class="mt-9 grid max-w-md grid-cols-3 gap-3.5">
                <div class="vl-glass p-4"><span class="inline-flex text-[#3d6f85]"><x-vl-subject-icon subject="physics" class="size-5" /></span><p class="mt-2 text-sm font-bold text-[#132a2e]">Fisika</p></div>
                <div class="vl-glass p-4"><span class="inline-flex text-[#9c7238]"><x-vl-subject-icon subject="chemistry" class="size-5" /></span><p class="mt-2 text-sm font-bold text-[#132a2e]">Kimia</p></div>
                <div class="vl-glass p-4"><span class="inline-flex text-[#2c7e6d]"><x-vl-subject-icon subject="biology" class="size-5" /></span><p class="mt-2 text-sm font-bold text-[#132a2e]">Biologi</p></div>
            </div>
        </section>

        <section class="vl-glass mx-auto w-full max-w-md p-7 sm:p-9">
            <div class="mb-7">
                <p class="text-sm font-bold text-[#2c7e6d]">Akun belajar baru</p>
                <h2 class="mt-2 font-['Newsreader'] text-3xl font-semibold tracking-tight text-[#132a2e]">Daftar siswa</h2>
                <p class="mt-2 text-sm leading-6 text-[#5a7475]">Isi data berikut untuk memulai. Akun baru otomatis mendapat akses siswa.</p>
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

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-[#24474d]">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                        class="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                        placeholder="Nama kamu">
                    @error('name')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#24474d]">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                        class="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                        placeholder="nama@email.com">
                    @error('email')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#24474d]">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                        class="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                        placeholder="Minimal 8 karakter">
                    @error('password')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#24474d]">Konfirmasi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                        class="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                        placeholder="Ulangi password">
                </div>
                <button type="submit" class="vl-button vl-button-primary vl-full mt-2 !py-3.5 !text-sm">
                    Buat akun siswa
                    <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="M4.5 10h11m-4.5-4.5L15.5 10 11 14.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>
            <p class="mt-6 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">Masuk</a></p>
        </section>
    </main>
@endsection
