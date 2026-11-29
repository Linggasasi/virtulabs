@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="mx-auto max-w-6xl">
        <a class="vl-back-link" href="{{ $subjectVideoSession ? route('virtulab.lab', $subjectSlug) : ($laboratory ? route('laboratories.show', $laboratory->slug) : route('dashboard')) }}">
            <i class="vl-icon icon-[hugeicons--arrow-left-01]"></i>
            {{ $subjectVideoSession || $laboratory ? 'Kembali ke laboratorium' : 'Kembali ke ringkasan' }}
        </a>

        <div class="mb-5 mt-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span>VIRTULABS MEETING ROOM</div>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#18343a]">{{ $title }}</h1>
                <p class="mt-2 text-sm text-[#718482]">
                    @if ($subjectVideoSession)
                        Ruang diskusi khusus {{ $subjectName }}.
                    @elseif ($laboratory)
                        Ruang diskusi khusus {{ $laboratory->name }}.
                    @else
                        Ruang diskusi umum VirtuLabs.
                    @endif
                    Masuk dengan nama akun Anda untuk mulai berkolaborasi.
                </p>
                @if ($roleLabel)
                    <span class="mt-3 inline-flex rounded-full border border-[#dce9e1] bg-white px-3 py-1 text-xs font-bold text-[#347d6d]">
                        {{ $roleLabel }}
                    </span>
                @endif
            </div>
            @if ($canEndSession && $subjectVideoSession)
                <form method="POST" action="{{ route('subject-video-calls.end', $subjectVideoSession) }}">
                    @csrf
                    <button type="submit" class="rounded-xl border border-[#f4c8d0] bg-[#fff0f2] px-3 py-2 text-xs font-bold text-[#a93c50] transition hover:bg-[#fce1e6]">
                        End Session
                    </button>
                </form>
            @endif
        </div>

        <div
            id="jitsi-meet"
            class="h-[72vh] min-h-[320px] max-h-[760px] overflow-hidden rounded-[20px] border border-[#dce8e1] bg-[#102a31] shadow-[0_18px_50px_rgba(16,42,49,0.12)]"
            data-domain="{{ $domain }}"
            data-room-name="{{ $roomName }}"
            data-user-name="{{ auth()->user()->name }}"
            data-jwt="{{ $jwt ?? '' }}"
        ></div>
        <p id="jitsi-status" class="mt-3 text-center text-xs text-[#718482]" role="status" aria-live="polite">
            Menghubungkan ke Jitsi Meet…
        </p>
        @if ($publicMeeting)
            <p class="mt-3 rounded-xl border border-[#f4d5a9] bg-[#fff5e8] p-3 text-xs leading-relaxed text-[#754516]" role="note">
                Ruang ini memakai Jitsi publik tanpa pembatasan akses JWT. Jangan gunakan untuk percakapan privat.
            </p>
        @endif
    </div>
@endsection

@push('scripts')
    @vite('resources/js/jitsi.js')
@endpush
