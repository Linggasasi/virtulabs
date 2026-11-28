@extends('layouts.app')

@section('title', 'Kuis & Evaluasi')

@section('content')
<div class="space-y-6">
    <div class="vl-lab-heading" style="margin-bottom: 10px;">
        <div>
            <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span> PRE-TEST &amp; POST-TEST</div>
            <h1>Kuis &amp; Evaluasi <span class="text-[#2c7e6d]">Pemahaman</span></h1>
            <p class="vl-lead">Ukur pemahamanmu sebelum memulai praktikum (Pre-Test) maupun setelah selesai belajar (Post-Test).</p>
        </div>
        <span class="vl-section-count">{{ str_pad((string) $quizzes->count(), 2, '0', STR_PAD_LEFT) }} KUIS</span>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($quizzes as $quiz)
            @php
                $isPreTest = str_contains(strtolower($quiz->title), 'pre-test');
                $record = $userBestScores->get($quiz->id);
                $labSlug = $quiz->laboratory?->slug ?? 'fisika';
            @endphp
            <article class="vl-glass flex flex-col justify-between p-6 transition hover:-translate-y-1">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="vl-subject-pill inline-flex items-center gap-1.5">
                            <x-vl-subject-icon :subject="$labSlug" class="size-3.5" />
                            {{ str_replace('Laboratorium ', '', $quiz->laboratory?->name ?? 'Sains') }}
                        </span>
                        <span class="rounded-full px-2.5 py-1 text-[10px] font-extrabold {{ $isPreTest ? 'bg-[#f7ebd6] text-[#9c7238]' : 'bg-[#dff2ea] text-[#1d5d50]' }}">
                            {{ $isPreTest ? 'SEBELUM BELAJAR' : 'SETELAH BELAJAR' }}
                        </span>
                    </div>

                    <h2 class="mt-4 font-['Newsreader'] text-xl font-semibold leading-snug text-[#132a2e]">
                        {{ $quiz->title }}
                    </h2>
                    <p class="mt-2 text-xs leading-relaxed text-[#5a7475]">
                        {{ $quiz->description }}
                    </p>
                </div>

                <div class="mt-5 border-t border-[#c4dad4]/60 pt-4">
                    <div class="mb-3 flex items-center justify-between text-[11px] font-semibold text-[#5a7475]">
                        <span>{{ $quiz->questions_count }} Soal Pilihan Ganda</span>
                        @if ($record)
                            <span class="font-mono font-bold text-[#2c7e6d]">Skor terbaik: {{ number_format((float) $record->best_score, 0) }}%</span>
                        @else
                            <span>Belum dikerjakan</span>
                        @endif
                    </div>
                    <a href="{{ route('quizzes.show', $quiz) }}" class="vl-button vl-button-primary vl-full">
                        {{ $record ? 'Kerjakan Ulang Kuis' : 'Mulai Kuis' }}
                        <i class="vl-icon vl-icon-arrow-right"></i>
                    </a>
                </div>
            </article>
        @empty
            <div class="vl-glass p-8 text-sm text-[#5a7475] md:col-span-3">
                Belum ada kuis tersedia. Jalankan seeder kuis untuk menyiapkan soal evaluasi.
            </div>
        @endforelse
    </div>
</div>
@endsection
