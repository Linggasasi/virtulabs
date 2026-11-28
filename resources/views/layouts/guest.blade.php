<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta-description', 'Laboratorium virtual untuk belajar sains melalui eksperimen yang interaktif.')">
    <title>@yield('title', 'VirtuLabs') · VirtuLabs</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/virtulab.css', 'resources/js/virtulab.js'])
</head>
<body class="vl-body antialiased">
    <header class="vl-glass-header sticky top-0 z-30">
        <nav class="mx-auto flex h-[76px] max-w-[1360px] items-center justify-between px-5 sm:px-9" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-[#132a2e]" aria-label="VirtuLabs, beranda">
                <span class="vl-brand-mark">
                    <x-vl-logo class="size-6" />
                </span>
                <span class="leading-tight">
                    <span class="block font-['Newsreader'] text-xl font-semibold tracking-tight text-[#132a2e]">VirtuLabs</span>
                    <span class="block text-[9px] font-bold tracking-[1.8px] text-[#5a7475]">INTERACTIVE SCIENCE LAB</span>
                </span>
            </a>
            </div>

            <div class="hidden items-center gap-2.5 md:flex">
                <span class="vl-online mr-1"><span></span> LAB ONLINE</span>
                <button type="button" data-open-ai-tutor class="vl-button vl-button-soft !py-2.5 !px-3.5">
                    <i class="vl-icon vl-icon-lightbulb"></i> Asisten AI
                </button>
                @auth
                    <a href="{{ route('dashboard') }}" class="vl-button vl-button-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="vl-button vl-button-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="vl-button vl-button-primary">Mulai belajar</a>
                @endauth
            </div>

            <button id="mobile-menu-button" type="button" class="inline-flex size-10 items-center justify-center rounded-xl border border-[#e5ece9] bg-white text-[#526e68] md:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Buka navigasi">
                <i class="vl-icon vl-icon-menu"></i>
            </button>
        </nav>

        <div id="mobile-menu" class="hidden border-t border-[#e5ece9] bg-white px-5 py-4 md:hidden">
            <div class="mx-auto flex max-w-[1360px] flex-col gap-1">
                <a href="#laboratorium" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-[#294a50] hover:bg-[#f4f7f5]">Laboratorium</a>
                <a href="{{ route('virtulab.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-[#294a50] hover:bg-[#f4f7f5]">Simulasi 3D</a>
                <a href="#cara-belajar" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-[#294a50] hover:bg-[#f4f7f5]">Cara belajar</a>
                <div class="mt-2 grid grid-cols-2 gap-2.5 border-t border-[#edf2ef] pt-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="vl-button vl-button-primary col-span-2">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="vl-button vl-button-outline">Masuk</a>
                        <a href="{{ route('register') }}" class="vl-button vl-button-primary">Daftar siswa</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @yield('content')

    <footer class="mt-8 border-t border-white/75 bg-white/55 backdrop-blur-md">
        <div class="mx-auto flex max-w-[1360px] flex-col gap-3 px-5 py-7 text-xs text-[#5a7475] sm:flex-row sm:items-center sm:justify-between sm:px-9">
            <a href="{{ route('home') }}" class="font-['Newsreader'] text-base font-semibold text-[#132a2e]">VirtuLabs</a>
            <p>Ruang belajar sains digital yang aman, interaktif, dan dapat diakses kapan saja.</p>
        </div>
    </footer>

    <x-ai-tutor-widget />
    <div class="vl-toast" id="vlToast" role="status" aria-live="polite"></div>
</body>
</html>
