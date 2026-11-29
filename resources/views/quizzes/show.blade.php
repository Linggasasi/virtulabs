@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
@php
    $labSlug = $quiz->laboratory?->slug ?? 'fisika';
    $isPreTest = str_contains(strtolower($quiz->title), 'pre-test');
@endphp

<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a class="vl-back-link" href="{{ route('quizzes.index') }}">
            <i class="vl-icon vl-icon-arrow-left"></i> Semua kuis
        </a>

        <div class="vl-glass p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="vl-subject-pill inline-flex items-center gap-1.5">
                    <x-vl-subject-icon :subject="$labSlug" class="size-3.5" />
                    {{ $quiz->laboratory?->name ?? 'Laboratorium Sains' }}
                </span>
                <span class="rounded-full px-3 py-1 text-[10px] font-extrabold {{ $isPreTest ? 'bg-[#f7ebd6] text-[#9c7238]' : 'bg-[#dff2ea] text-[#1d5d50]' }}">
                    {{ $isPreTest ? 'PRE-TEST · SEBELUM BELAJAR' : 'POST-TEST · SETELAH BELAJAR' }}
                </span>
            </div>
            <h1 class="mt-3 font-['Newsreader'] text-3xl font-semibold tracking-tight text-[#132a2e]">
                {{ $quiz->title }}
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-[#5a7475]">
                {{ $quiz->description }}
            </p>
        </div>
    </div>

    @if ($review)
        <section class="vl-glass border-2 border-[#7cc6ae] p-6 sm:p-8" role="status">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span> HASIL EVALUASI</div>
                    <h2 class="mt-2 font-['Newsreader'] text-2xl font-semibold text-[#132a2e]">
                        Skor Anda: <span class="font-mono text-[#2c7e6d]">{{ number_format((float) $review['score'], 0) }} / 100</span>
                    </h2>
                    <p class="mt-1 text-xs text-[#5a7475]">
                        Menjawab benar <strong>{{ $review['correct_count'] }}</strong> dari <strong>{{ $review['total'] }}</strong> soal.
                        @if ($review['saved_to_account'])
                            Skor telah disimpan ke riwayat evaluasi akun Anda.
                        @else
                            Masuk ke akun siswa jika ingin menyimpan riwayat skor ke dashboard.
                        @endif
                    </p>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ route('quizzes.show', $quiz) }}" class="vl-button vl-button-outline">Ulangi Kuis</a>
                    <a href="{{ route('virtulab.index') }}" class="vl-button vl-button-primary">Lanjut ke Lab 3D</a>
                </div>
            </div>
        </section>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-xs font-semibold text-rose-800" role="alert">
            Pastikan semua pertanyaan sudah dipilih jawabannya sebelum mengirim kuis.
        </div>
    @endif

    <form method="POST" action="{{ route('quizzes.submit', $quiz) }}" class="space-y-5">
        @csrf

        @foreach ($quiz->questions as $index => $question)
            @php
                $detail = $review['details'][$question->id] ?? null;
                $options = [
                    'a' => $question->option_a,
                    'b' => $question->option_b,
                    'c' => $question->option_c,
                    'd' => $question->option_d,
                ];
            @endphp
            <article class="vl-glass p-6">
                <div class="flex items-start justify-between gap-3">
                    <p class="font-mono text-xs font-bold text-[#2c7e6d]">SOAL {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</p>
                    @if ($detail)
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $detail['is_correct'] ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $detail['is_correct'] ? 'Benar' : 'Kurang tepat' }}
                        </span>
                    @endif
                </div>

                <h3 class="mt-2 text-sm font-bold leading-relaxed text-[#132a2e]">
                    {{ $question->question }}
                </h3>

                <div class="mt-4 grid gap-2.5">
                    @foreach ($options as $key => $label)
                        @php
                            $isChosen = $detail ? $detail['chosen'] === $key : old("answers.{$question->id}") === $key;
                            $isExpected = $detail && $detail['expected'] === $key;
                            $stateClass = 'border-white/90 bg-white/65 hover:bg-white/90';
                            if ($detail) {
                                if ($isExpected) {
                                    $stateClass = 'border-emerald-400 bg-emerald-50/90 text-emerald-950';
                                } elseif ($isChosen && ! $detail['is_correct']) {
                                    $stateClass = 'border-rose-300 bg-rose-50/90 text-rose-900';
                                }
                            }
                        @endphp
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 text-xs transition {{ $stateClass }}">
                            <input type="radio"
                                name="answers[{{ $question->id }}]"
                                value="{{ $key }}"
                                @checked($isChosen)
                                @disabled((bool) $review)
                                required
                                class="size-4 accent-[#2c7e6d]">
                            <span class="font-mono text-[11px] font-bold uppercase text-[#5a7475]">{{ $key }}.</span>
                            <span class="flex-1 font-medium text-[#132a2e]">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </article>
        @endforeach

        @if (! $review)
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="submit" class="vl-button vl-button-primary !px-6 !py-3.5 !text-sm">
                    Kirim Jawaban &amp; Lihat Skor
                    <i class="vl-icon vl-icon-arrow-right"></i>
                </button>
            </div>
        @endif
    </form>
</div>
@endsection
