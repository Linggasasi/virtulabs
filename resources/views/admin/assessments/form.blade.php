@extends('layouts.admin')

@section('title', $assessment ? 'Ubah soal evaluasi' : 'Tambah soal evaluasi')

@section('admin-content')
    <section class="mx-auto max-w-3xl">
        <a href="{{ route('admin.assessments.index') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-700"><i class="vl-icon icon-[hugeicons--arrow-left-01]" aria-hidden="true"></i> Kembali ke evaluasi</a>
        <div class="mt-5">
            <p class="text-sm font-semibold text-blue-700">Bank soal resmi</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">{{ $assessment ? 'Ubah soal' : 'Tambah soal' }}</h1>
            <p class="mt-2 text-sm text-slate-600">Gunakan pertanyaan dan kunci jawaban dari materi resmi. Kunci jawaban tidak ditampilkan kepada siswa.</p>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $assessment ? route('admin.assessments.update', $assessment) : route('admin.assessments.store') }}" class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
            @csrf
            @if ($assessment)
                @method('PUT')
            @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="module_slug" class="mb-2 block text-sm font-semibold text-slate-700">Modul simulasi</label>
                    <select id="module_slug" name="module_slug" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                        <option value="">Pilih modul</option>
                        @foreach ($modules as $slug => $module)
                            <option value="{{ $slug }}" @selected(old('module_slug', $assessment?->module_slug) === $slug)>{{ $module['name'] }} · {{ $module['subject'] }}</option>
                        @endforeach
                    </select>
                    @error('module_slug')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="type" class="mb-2 block text-sm font-semibold text-slate-700">Tahap evaluasi</label>
                    <select id="type" name="type" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                        <option value="pretest" @selected(old('type', $assessment?->type) === 'pretest')>Pretest</option>
                        <option value="posttest" @selected(old('type', $assessment?->type) === 'posttest')>Posttest</option>
                    </select>
                    @error('type')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="question_text" class="mb-2 block text-sm font-semibold text-slate-700">Pertanyaan</label>
                <textarea id="question_text" name="question_text" rows="3" maxlength="2000" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm">{{ old('question_text', $assessment?->question_text) }}</textarea>
                @error('question_text')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
            </div>

            @foreach (['A', 'B', 'C', 'D'] as $option)
                <div>
                    <label for="option_{{ $option }}" class="mb-2 block text-sm font-semibold text-slate-700">Pilihan {{ $option }}</label>
                    <input id="option_{{ $option }}" name="options[{{ $option }}]" value="{{ old('options.'.$option, $assessment?->options[$option] ?? '') }}" maxlength="500" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm">
                    @error('options.'.$option)<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
            @endforeach

            <div>
                <label for="correct_option" class="mb-2 block text-sm font-semibold text-slate-700">Kunci jawaban</label>
                <select id="correct_option" name="correct_option" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                    @foreach (['A', 'B', 'C', 'D'] as $option)
                        <option value="{{ $option }}" @selected(old('correct_option', $assessment?->correct_option) === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                @error('correct_option')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.assessments.index') }}" class="rounded-xl border border-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">{{ $assessment ? 'Simpan perubahan' : 'Simpan soal' }}</button>
            </div>
        </form>
    </section>
@endsection
