@extends('layouts.app')

@section('title', $material->title)

@section('content')
    @php
        $primaryExperiment = $material->experiments->first();
        $simSlug = $primaryExperiment?->simulation_type ?: match ($material->laboratory->slug) {
            'fisika' => 'physics',
            'kimia' => 'chemistry',
            'biologi' => 'biology',
            default => null,
        };
    @endphp

    <div class="vl-lab-heading">
        <div>
            <a class="vl-back-link" href="{{ route('laboratories.show', $material->laboratory->slug) }}">
                <i class="vl-icon vl-icon-arrow-left"></i> {{ $material->laboratory->name }}
            </a>
            <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span>MATERI PEMBELAJARAN · {{ strtoupper($material->laboratory->slug) }}</div>
            <h1>{{ $material->title }}</h1>
            @if ($material->description)
                <p class="vl-lead">{{ $material->description }}</p>
            @endif
        </div>
        <div class="vl-mode-tabs" role="tablist" aria-label="Mode belajar materi">
            <button type="button" role="tab" aria-selected="true" class="vl-mode-tab is-active" data-material-mode="theory">
                <span>01</span> Teori
            </button>
            <button type="button" role="tab" aria-selected="false" class="vl-mode-tab" data-material-mode="practice">
                <span>02</span> Praktik
            </button>
        </div>
    </div>

    <div class="vl-theory-layout">
        <article class="vl-theory-main" aria-labelledby="isi-materi">
            <section data-material-panel="theory" class="vl-panel is-active">
                <div class="vl-content-kicker">PENGANTAR MATERI · TEORI</div>
                <h2 id="isi-materi">Isi materi</h2>
                <div class="vl-theory-intro whitespace-pre-line">{{ $material->content }}</div>

                <div class="vl-panel-cta">
                    <div>
                        <strong>Siap mencoba praktiknya?</strong>
                        <p>Lihat tujuan, langkah praktikum, dan simulasi 3D interaktif untuk materi ini.</p>
                    </div>
                    <button type="button" class="vl-button vl-button-primary" data-go-material-practice>
                        Lanjut ke Praktik <i class="vl-icon vl-icon-arrow-right"></i>
                    </button>
                </div>
            </section>

            <section data-material-panel="practice" class="vl-panel" hidden>
                <div class="vl-content-kicker">PANDUAN PRAKTIKUM</div>
                <h2>Praktik &amp; Simulasi</h2>

                @forelse ($material->experiments as $experiment)
                    <div class="mt-4 space-y-4">
                        <h3 class="text-base font-bold text-[#132a2e]">{{ $experiment->title }}</h3>

                        @if ($experiment->objectives)
                            <div class="vl-objective-box">
                                <span class="vl-objective-icon"><i class="vl-icon vl-icon-target"></i></span>
                                <div>
                                    <strong>Tujuan eksperimen</strong>
                                    <p class="whitespace-pre-line">{{ $experiment->objectives }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($experiment->instructions)
                            <div class="vl-theory-intro whitespace-pre-line">{{ $experiment->instructions }}</div>
                        @endif

                        @php
                            $expSimSlug = $experiment->simulation_type ?: $simSlug;
                        @endphp
                        <div class="flex flex-wrap gap-3 pt-2">
                            <a href="{{ $expSimSlug ? route('virtulab.lab', ['slug' => $expSimSlug, 'material' => $material->id, 'mode' => 'practice']) : route('virtulab.index') }}" class="vl-button vl-button-primary">
                                Buka Simulasi 3D Interaktif <i class="vl-icon vl-icon-arrow-right"></i>
                            </a>
                            <a href="{{ route('experiments.show', $experiment) }}" class="vl-button vl-button-outline">
                                Halaman panduan lengkap
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="vl-panel-cta mt-4">
                        <div>
                            <strong>Praktik melalui Simulasi 3D {{ $material->laboratory->name }}</strong>
                            <p>Gunakan ruang praktik virtual 3D untuk menguji konsep materi ini secara langsung.</p>
                        </div>
                        <a href="{{ $simSlug ? route('virtulab.lab', $simSlug) : route('virtulab.index') }}" class="vl-button vl-button-primary">
                            Buka Simulasi 3D <i class="vl-icon vl-icon-arrow-right"></i>
                        </a>
                    </div>
                @endforelse
            </section>
        </article>

        <aside class="vl-theory-aside">
            <div class="vl-formula-card">
                <div class="vl-aside-heading">
                    <span class="vl-aside-icon"><i class="vl-icon vl-icon-lab"></i></span>
                    <span><strong>Eksperimen terkait</strong><small>Lanjutkan ke praktik</small></span>
                </div>

                @forelse ($material->experiments as $experiment)
                    <div class="vl-formula-row">
                        <small>{{ $experiment->description ?: 'Panduan eksperimen' }}</small>
                        <a href="{{ route('experiments.show', $experiment) }}" class="vl-arrow-link mt-1">
                            {{ $experiment->title }} <i class="vl-icon vl-icon-arrow"></i>
                        </a>
                    </div>
                @empty
                    <div class="vl-formula-row">
                        <small>Gunakan simulasi 3D {{ $material->laboratory->name }} untuk mempraktikkan materi ini.</small>
                    </div>
                @endforelse

                @if ($simSlug)
                    <div class="pt-3">
                        <a href="{{ route('virtulab.lab', ['slug' => $simSlug, 'material' => $material->id]) }}" class="vl-button vl-button-primary vl-full">
                            Mulai Simulasi 3D <i class="vl-icon vl-icon-arrow-right"></i>
                        </a>
                    </div>
                @endif
            </div>

            <div class="vl-info-card">
                <i class="vl-icon vl-icon-lightbulb"></i>
                <div>
                    <strong>Semua topik</strong>
                    <p>Kembali ke daftar materi dan eksperimen di {{ $material->laboratory->name }}.</p>
                    <a href="{{ route('laboratories.show', $material->laboratory->slug) }}" class="vl-button vl-button-outline vl-full">
                        Lihat laboratorium <i class="vl-icon vl-icon-arrow-right"></i>
                    </a>
                </div>
            </div>
        </aside>
    </div>

    <x-jitsi-student-call :topic="$material->laboratory->name.' · '.$material->title" />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = [...document.querySelectorAll('[data-material-mode]')];
            const panels = [...document.querySelectorAll('[data-material-panel]')];
            const switchMaterialMode = (mode) => {
                tabs.forEach((tab) => {
                    const active = tab.dataset.materialMode === mode;
                    tab.classList.toggle('is-active', active);
                    tab.setAttribute('aria-selected', String(active));
                });
                panels.forEach((panel) => {
                    const active = panel.dataset.materialPanel === mode;
                    panel.classList.toggle('is-active', active);
                    panel.hidden = !active;
                });
            };
            tabs.forEach((tab) => tab.addEventListener('click', () => switchMaterialMode(tab.dataset.materialMode)));
            document.querySelector('[data-go-material-practice]')?.addEventListener('click', () => switchMaterialMode('practice'));
        });
    </script>
@endsection
