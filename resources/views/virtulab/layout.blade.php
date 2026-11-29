<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'VirtuLab' }} · VirtuLab</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/virtulab.css', 'resources/css/design-system.css', 'resources/js/virtulab.js'])
</head>
<body class="vl-body">
    <div class="vl-app-shell">
        <aside class="vl-sidebar is-ready" id="vlSidebar">
            <a class="vl-brand" href="{{ route('virtulab.index') }}">
                <span class="vl-brand-mark"><i class="vl-icon icon-[hugeicons--flask-conical]"></i></span>
                <span><strong>VirtuLab</strong><small>INTERACTIVE SCIENCE LAB</small></span>
            </a>

            <div class="vl-nav-label">WORKSPACE</div>
            <nav class="vl-nav">
                <a href="{{ route('virtulab.index') }}" class="vl-nav-link {{ request()->routeIs('virtulab.index') ? 'is-active' : '' }}">
                    <i class="vl-icon icon-[hugeicons--grid]"></i><span>Dashboard</span>
                </a>
                @foreach($labs as $item)
                    <a href="{{ route('virtulab.lab', $item['slug']) }}" class="vl-nav-link {{ request()->route('slug') === $item['slug'] ? 'is-active' : '' }}">
                        @php
                            $navIcon = match ($item['slug']) {
                                'mechanics-3d' => 'icon-[hugeicons--rocket-01]',
                                'electromagnetism-3d' => 'icon-[hugeicons--magnet-01]',
                                'optics-waves-3d' => 'icon-[hugeicons--glasses]',
                                'astronomy-3d' => 'icon-[hugeicons--globe-02]',
                                'atomic-orbitals-3d' => 'icon-[hugeicons--atom-01]',
                                'molecular-geometry-3d' => 'icon-[hugeicons--molecules]',
                                'organic-crystal-3d' => 'icon-[hugeicons--diamond-01]',
                                'kinetics-equilibrium-3d' => 'icon-[hugeicons--flask-conical]',
                                'cell-molecular-3d' => 'icon-[hugeicons--dna-01]',
                                'human-anatomy-3d' => 'icon-[hugeicons--heart-check]',
                                'botany-ecology-3d' => 'icon-[hugeicons--leaf-01]',
                                default => 'icon-[hugeicons--atom-01]',
                            };
                        @endphp
                        <i class="vl-icon {{ $navIcon }}"></i>
                        <span>{{ $item['name'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="vl-nav-label vl-nav-label-spaced">LEARNING</div>
            <a href="{{ route('virtulab.index') }}#learning-path" class="vl-nav-link"><i class="vl-icon icon-[hugeicons--book-01]"></i><span>Materi & Modul</span></a>

            <div class="vl-sidebar-bottom">
                <div class="vl-sidebar-note">
                    <span class="vl-note-dot"></span>
                    <strong>Ruang belajar digital</strong>
                    <p>Pelajari konsep sains, lakukan eksperimen virtual, lalu amati hasilnya secara langsung.</p>
                </div>
                <div class="vl-user-mini"><span class="vl-avatar">ST</span><span><strong>Student Workspace</strong><small>Student account</small></span></div>
            </div>
        </aside>

        <main class="vl-main">
            <header class="vl-topbar">
                <button class="vl-mobile-menu" id="vlMobileMenu" type="button" aria-label="Buka navigasi" aria-controls="vlSidebar" aria-expanded="false"><i class="vl-icon icon-[hugeicons--menu-01]"></i></button>
                <div class="vl-breadcrumb"><a href="{{ route('virtulab.index') }}">Workspace</a><span>›</span><strong>{{ $pageTitle ?? 'Dashboard' }}</strong></div>
                <div class="vl-topbar-actions">
                    <span class="vl-online"><span></span> LAB ONLINE</span>
                    <button class="vl-help-button" title="Informasi"><i class="vl-icon icon-[hugeicons--circle-question-mark]"></i></button>
                </div>
            </header>
            <div class="vl-content">
                @yield('content')
            </div>
        </main>
    </div>
    <div class="vl-toast" id="vlToast" role="status" aria-live="polite"></div>
</body>
</html>
