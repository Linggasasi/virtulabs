@extends('layouts.admin')

@section('title', 'Kelola evaluasi modul')

@section('admin-content')
    <section>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-blue-700">Bank soal resmi</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Evaluasi modul</h1>
                <p class="mt-2 text-sm text-slate-600">Kelola soal pretest dan posttest untuk setiap simulasi 3D.</p>
            </div>
            <a href="{{ route('admin.assessments.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                Tambah soal <span aria-hidden="true">+</span>
            </a>
        </div>

        @if (session('status'))
            <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('status') }}
            </div>
        @endif

        <div class="mt-7 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            @if ($assessments->isEmpty())
                <div class="px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-slate-800">Belum ada soal evaluasi</p>
                    <p class="mt-1 text-sm text-slate-500">Masukkan soal dari materi resmi. Tidak ada soal contoh yang dibuat otomatis.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3">Modul</th>
                                <th scope="col" class="px-5 py-3">Tahap</th>
                                <th scope="col" class="px-5 py-3">Pertanyaan</th>
                                <th scope="col" class="px-5 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($assessments as $assessment)
                                <tr>
                                    <td class="px-5 py-4 font-medium text-slate-800">{{ $modules[$assessment->module_slug]['name'] ?? $assessment->module_slug }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ $assessment->type === 'pretest' ? 'Pretest' : 'Posttest' }}</td>
                                    <td class="max-w-xl px-5 py-4 text-slate-600">{{ $assessment->question_text }}</td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-4">
                                            <a href="{{ route('admin.assessments.edit', $assessment) }}" class="font-semibold text-blue-700 hover:text-blue-800">Ubah</a>
                                            <form method="POST" action="{{ route('admin.assessments.destroy', $assessment) }}" onsubmit="return confirm('Hapus soal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-semibold text-rose-700 hover:text-rose-800">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($assessments->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">{{ $assessments->links() }}</div>
                @endif
            @endif
        </div>
    </section>
@endsection
