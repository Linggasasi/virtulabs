@extends('layouts.app')

@section('title', 'Persiapan Video Call '.$subjectName)

@section('content')
    <section class="mx-auto max-w-3xl rounded-[22px] border border-[#dce8e1] bg-white p-6 shadow-[0_18px_50px_rgba(16,42,49,0.10)] sm:p-9">
        <a class="vl-back-link" href="{{ route('virtulab.lab', $slug) }}">
            <i class="vl-icon icon-[hugeicons--arrow-left-01]"></i>
            Back
        </a>

        <div class="mt-7 text-center">
            <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-[#e8f1eb] text-[#347d6d]">
                <i class="vl-icon icon-[hugeicons--video-01] text-2xl" aria-hidden="true"></i>
            </span>
            <p class="mt-5 vl-content-kicker">PRE-JOIN CHECK</p>
            <h1 class="mt-1 text-2xl font-extrabold text-[#18343a]">Video Call {{ $subjectName }}</h1>
            <p class="mt-2 text-sm text-[#718482]">Periksa mata pelajaran dan peran Anda sebelum masuk ke ruang.</p>
        </div>

        <dl class="mt-7 grid gap-3 sm:grid-cols-2">
            <div class="rounded-2xl bg-[#f5f8ff] p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#71809b]">Mata pelajaran</dt>
                <dd class="mt-1 font-bold text-[#18343a]">{{ $subjectName }}</dd>
            </div>
            <div class="rounded-2xl bg-[#f5f8ff] p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#71809b]">Peran akun</dt>
                <dd class="mt-1 font-bold text-[#18343a]">{{ $roleLabel }}</dd>
            </div>
            <div class="rounded-2xl bg-[#f5f8ff] p-4 sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#71809b]">Room</dt>
                <dd class="mt-1 break-all font-mono text-sm font-semibold text-[#18343a]">{{ $session->roomName() }}</dd>
            </div>
        </dl>

        <p class="mt-4 rounded-xl border border-[#e2e9f5] bg-[#f5f8ff] p-3 text-xs leading-relaxed text-[#52617c]">
            Jitsi akan meminta izin kamera dan mikrofon setelah Anda memilih Join Now. Preview perangkat ditangani langsung oleh Jitsi.
        </p>
        @unless (config('services.jitsi.jwt_enabled'))
            <p class="mt-3 rounded-xl border border-[#f4d5a9] bg-[#fff5e8] p-3 text-xs leading-relaxed text-[#754516]" role="note">
                Jitsi publik tidak membatasi akses dengan login VirtuLabs. Nama room acak bukan kontrol akses; aktifkan JWT/deployment terlindungi sebelum memakai room untuk sesi privat.
            </p>
        @endunless

        <form method="POST" action="{{ route('subject-video-calls.enter', ['slug' => $slug, 'session' => $session]) }}" class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            @csrf
            <a href="{{ route('virtulab.lab', $slug) }}" class="vl-button vl-button-soft text-center">Back</a>
            <button type="submit" class="vl-button vl-button-primary">
                Join Now
                <i class="vl-icon icon-[hugeicons--arrow-right-01]"></i>
            </button>
        </form>
    </section>
@endsection
