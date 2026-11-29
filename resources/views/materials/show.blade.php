@extends('layouts.app')

@section('title', $material->title)

@section('content')
    <div class="vl-lab-heading">
        <div>
            <a class="vl-back-link" href="{{ route('laboratories.show', $material->laboratory->slug) }}">
                <i class="vl-icon icon-[hugeicons--arrow-left-01]"></i> {{ $material->laboratory->name }}
            </a>
            <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span>MATERI PEMBELAJARAN · {{ strtoupper($material->laboratory->slug) }}</div>
            <h1>{{ $material->title }}</h1>
            @if ($material->description)
                <p class="vl-lead">{{ $material->description }}</p>
            @endif
        </div>
    </div>

    <div class="vl-theory-layout">
        <article class="vl-theory-main" aria-labelledby="isi-materi">
            @php
                $theory = json_decode($material->content, true);
                $structuredTheory = is_array($theory)
                    && isset($theory['overview'])
                    && isset($theory['sections'])
                    && is_array($theory['sections']);
            @endphp

            @if ($structuredTheory)
                <div class="vl-content-kicker">PENGANTAR MATERI</div>
                <h2 id="isi-materi">Tujuan pembelajaran</h2>
                @if (! empty($theory['objective']))
                    <div class="vl-objective-box">
                        <span class="vl-objective-icon"><i class="vl-icon icon-[hugeicons--target-01]"></i></span>
                        <div><strong>Capaian utama</strong><p>{{ $theory['objective'] }}</p></div>
                    </div>
                @endif
                <div class="vl-theory-intro">{{ $theory['overview'] }}</div>

                @foreach ($theory['sections'] as $section)
                    @if (! empty($section['heading']) || ! empty($section['summary']))
                        <section class="mt-7">
                            @if (! empty($section['heading']))
                                <h3>{{ $section['heading'] }}</h3>
                            @endif
                            @if (! empty($section['summary']))
                                <p class="vl-theory-intro">{{ $section['summary'] }}</p>
                            @endif
                            @if (! empty($section['key_points']) && is_array($section['key_points']))
                                <ul class="mt-4 space-y-2 pl-5 text-sm leading-relaxed text-[#6f8580]">
                                    @foreach ($section['key_points'] as $keyPoint)
                                        <li class="list-disc">{{ $keyPoint }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </section>
                    @endif
                @endforeach

                @if (! empty($theory['formulas']) && is_array($theory['formulas']))
                    <section class="mt-7">
                        <h3>Rumus & persamaan inti</h3>
                        <div class="vl-concept-list">
                            @foreach ($theory['formulas'] as $formula)
                                <div class="vl-concept-item">
                                    <span class="vl-concept-number">{{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <strong>{{ $formula['label'] ?? 'Rumus' }}</strong>
                                        <p>{{ $formula['value'] ?? '' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if (! empty($theory['simulation_3d_notes']))
                    <section class="mt-7 rounded-2xl border border-[#dce9e1] bg-[#edf6f1] p-5">
                        <strong>Catatan visualisasi 3D</strong>
                        <p class="mt-2 text-sm leading-relaxed text-[#718482]">{{ $theory['simulation_3d_notes'] }}</p>
                    </section>
                @endif
            @else
                <div class="vl-content-kicker">PENGANTAR MATERI</div>
                <h2 id="isi-materi">Isi materi</h2>
                <div class="vl-theory-intro whitespace-pre-line">{{ $material->content }}</div>
            @endif
        </article>

        <aside class="vl-theory-aside">
            <div class="vl-formula-card">
                <div class="vl-aside-heading">
                    <span class="vl-aside-icon"><i class="vl-icon icon-[hugeicons--microscope]"></i></span>
                    <span><strong>Eksperimen terkait</strong><small>Lanjutkan ke praktik</small></span>
                </div>

                @forelse ($material->experiments as $experiment)
                    <div class="vl-formula-row">
                        <small>{{ $experiment->description ?: 'Panduan eksperimen' }}</small>
                        <a href="{{ route('experiments.show', $experiment) }}" class="vl-arrow-link mt-1">
                            {{ $experiment->title }} <i class="vl-icon icon-[hugeicons--arrow-right-01]"></i>
                        </a>
                    </div>
                @empty
                    <div class="vl-formula-row">
                        <small>Belum ada eksperimen yang dihubungkan dengan materi ini.</small>
                    </div>
                @endforelse
            </div>

            <div class="vl-info-card">
                <i class="vl-icon icon-[hugeicons--lightbulb]"></i>
                <div>
                    <strong>Semua topik</strong>
                    <p>Kembali ke daftar materi dan eksperimen di {{ $material->laboratory->name }}.</p>
                    <a href="{{ route('laboratories.show', $material->laboratory->slug) }}" class="vl-button vl-button-outline vl-full">
                        Lihat laboratorium <i class="vl-icon icon-[hugeicons--arrow-right-01]"></i>
                    </a>
                </div>
            </div>
        </aside>
    </div>
@endsection
