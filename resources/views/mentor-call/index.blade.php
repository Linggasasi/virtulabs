@extends('layouts.app')

@section('title', 'Video Call Mentor')

@section('content')
@php
    $isMentorMode = filled($initialRoom);
@endphp

<div id="mentorCallRoot" data-initial-room="{{ $initialRoom }}">
    <div class="vl-lab-heading" style="margin-bottom: 18px;">
        <div>
            <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span> LIVE MENTORING</div>
            <h1 style="font-size: 28px; margin: 6px 0 4px;">Bimbingan Video Call <span class="text-[#2c7e6d]">Mentor</span></h1>
            <p class="vl-lead" style="font-size: 13px;">Konsultasi langsung dengan mentor dan bagikan layar simulasi praktikum Anda.</p>
        </div>
        <span class="vl-practice-status" id="callConnectionBadge">
            <i></i> <span id="callStatusText">SIAP TERHUBUNG</span>
        </span>
    </div>

    <div class="vl-practice-layout">
        <!-- Left: Video Stage -->
        <section class="vl-scene-card flex flex-col">
            <div class="vl-scene-toolbar">
                <div>
                    <span class="vl-scene-live-dot"></span>
                    <strong>RUANG VIDEO CALL</strong>
                </div>
                <div id="activeRoomPill" class="hidden items-center gap-2">
                    <span class="rounded-full bg-[#e2f5ec] px-2.5 py-1 text-[10px] font-extrabold text-[#1d5d50]">
                        KODE: <code id="activeRoomCode" class="font-mono">—</code>
                    </span>
                    <button type="button" id="copyRoomLinkBtn"
                        class="rounded-lg border border-[#cde4da] bg-white px-2.5 py-1 text-[10px] font-bold text-[#1d5d50] transition hover:bg-[#e2f5ec]">
                        Salin Link
                    </button>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-[15px] border border-white/75 bg-[#122d33]" style="height: 410px;">
                <video id="remoteVideo" autoplay playsinline class="h-full w-full object-cover"></video>

                <div id="remotePlaceholder" class="absolute inset-0 flex flex-col items-center justify-center gap-2.5 px-6 text-center text-[#d7eee5]">
                    <div class="flex size-14 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-2xl backdrop-blur-md">
                        <i class="vl-icon vl-icon-signal"></i>
                    </div>
                    <h2 class="font-['Newsreader'] text-xl font-semibold text-white" id="placeholderTitle">Ruang Bimbingan Siap</h2>
                    <p class="max-w-sm text-xs leading-relaxed text-[#b4d1ca]" id="placeholderBody">
                        Pilih peran Anda di panel kanan: mulai panggilan baru sebagai siswa, atau gabung sebagai mentor.
                    </p>
                </div>

                <!-- Local Camera PiP (hidden until camera starts so it never overlaps placeholder) -->
                <div id="localPipBox" class="hidden absolute bottom-3.5 right-3.5 w-36 overflow-hidden rounded-xl border border-white/40 bg-[#0d2227] shadow-xl sm:w-44">
                    <video id="localVideo" autoplay muted playsinline class="h-24 w-full object-cover sm:h-28"></video>
                    <div class="bg-black/55 px-2.5 py-1 text-[10px] font-bold text-[#e5f1ec] backdrop-blur-sm">
                        Kamera Anda
                    </div>
                </div>
            </div>

            <!-- In-Call Controls -->
            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 pt-1">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="toggleMicBtn" disabled class="vl-button vl-button-outline !py-2 !px-3.5 !text-[11px] disabled:cursor-not-allowed disabled:opacity-45">
                        Mic Aktif
                    </button>
                    <button type="button" id="toggleCamBtn" disabled class="vl-button vl-button-outline !py-2 !px-3.5 !text-[11px] disabled:cursor-not-allowed disabled:opacity-45">
                        Kamera Aktif
                    </button>
                    <button type="button" id="shareScreenBtn" disabled class="vl-button vl-button-soft !py-2 !px-3.5 !text-[11px] disabled:cursor-not-allowed disabled:opacity-45">
                        Bagikan Layar
                    </button>
                </div>
                <button type="button" id="endCallBtn" disabled
                    class="rounded-[13px] bg-rose-600 px-4 py-2 text-[11px] font-extrabold text-white shadow-sm transition hover:bg-rose-700 disabled:cursor-not-allowed disabled:opacity-40">
                    Akhiri Panggilan
                </button>
            </div>
        </section>

        <!-- Right: Clean Tabbed Panel (Student / Mentor) -->
        <aside class="vl-control-card">
            <div class="vl-segmented" role="tablist" aria-label="Pilih peran panggilan">
                <button type="button" data-call-tab="student" class="{{ $isMentorMode ? '' : 'is-active' }}" role="tab" aria-selected="{{ $isMentorMode ? 'false' : 'true' }}">
                    Saya Siswa
                </button>
                <button type="button" data-call-tab="mentor" class="{{ $isMentorMode ? 'is-active' : '' }}" role="tab" aria-selected="{{ $isMentorMode ? 'true' : 'false' }}">
                    Saya Mentor
                </button>
            </div>

            <!-- Student Panel -->
            <div data-call-panel="student" @if($isMentorMode) hidden @endif class="space-y-3.5">
                <div class="vl-control-head" style="padding-bottom: 10px;">
                    <span class="vl-control-icon"><i class="vl-icon vl-icon-lab"></i></span>
                    <div>
                        <strong>Minta Bimbingan Mentor</strong>
                        <small>Buat ruang lalu kirim link ke mentor</small>
                    </div>
                </div>

                <form id="startCallForm" class="space-y-3">
                    <div>
                        <label for="callerName" class="mb-1 block text-[11px] font-bold text-[#24474d]">Nama Anda</label>
                        <input id="callerName" type="text" value="{{ auth()->user()?->name ?? '' }}" placeholder="Contoh: Rava"
                            class="vl-glass-input w-full px-3 py-2 text-xs outline-none">
                    </div>
                    <div>
                        <label for="callTopic" class="mb-1 block text-[11px] font-bold text-[#24474d]">Topik Kesulitan</label>
                        <input id="callTopic" type="text" required value="{{ $initialTopic ?: 'Konsultasi Praktikum Sains' }}"
                            placeholder="Contoh: Fisika · Gerak Parabola"
                            class="vl-glass-input w-full px-3 py-2 text-xs outline-none">
                    </div>
                    <div>
                        <label for="callNotes" class="mb-1 block text-[11px] font-bold text-[#24474d]">Catatan Singkat (Opsional)</label>
                        <textarea id="callNotes" rows="2" placeholder="Bagian mana yang membuat bingung?"
                            class="vl-glass-input w-full px-3 py-2 text-xs outline-none"></textarea>
                    </div>
                    <button type="submit" id="startCallBtn" class="vl-button vl-button-primary vl-full">
                        Buat Ruang &amp; Mulai Video Call
                    </button>
                </form>

                <div id="shareGuideBox" class="hidden rounded-xl border border-[#a6d3c2] bg-[#e8f6ef] p-3 text-[11px] text-[#1d5d50]">
                    <p class="font-extrabold">Cara mentor masuk ke ruang Anda:</p>
                    <ol class="mt-1.5 list-inside list-decimal space-y-1 text-[#24474d]">
                        <li>Klik <strong>Salin Link</strong> di atas lalu kirim ke mentor (WhatsApp/chat).</li>
                        <li>Atau mentor buka halaman <strong>Video Call Mentor</strong> lalu klik <strong>Terima</strong> di antrean.</li>
                    </ol>
                </div>
            </div>

            <!-- Mentor Panel -->
            <div data-call-panel="mentor" @if(! $isMentorMode) hidden @endif class="space-y-4">
                <div class="vl-control-head" style="padding-bottom: 10px;">
                    <span class="vl-control-icon"><i class="vl-icon vl-icon-sliders"></i></span>
                    <div>
                        <strong>Masuk Sebagai Mentor</strong>
                        <small>Gabung pakai kode atau terima antrean</small>
                    </div>
                </div>

                <form id="joinCallForm" class="flex gap-2">
                    <input id="joinRoomInput" type="text" value="{{ $initialRoom }}" placeholder="VLAB-XXXX"
                        class="vl-glass-input flex-1 px-3 py-2 text-xs font-bold uppercase tracking-wider outline-none">
                    <button type="submit" id="joinCallBtn" class="vl-button vl-button-primary shrink-0 !py-2 !px-4">
                        Gabung
                    </button>
                </form>

                <div class="border-t border-[#c4dad4]/60 pt-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-extrabold uppercase tracking-[1.3px] text-[#5a7475]">Siswa Menunggu</span>
                        <span class="text-[10px] font-semibold text-[#2c7e6d]">Auto-refresh</span>
                    </div>
                    <div id="mentorQueueList" class="mt-2.5 max-h-52 space-y-2 overflow-y-auto pr-1">
                        @forelse ($activeRooms as $room)
                            <div class="flex items-center justify-between gap-2 rounded-xl border border-white/85 bg-white/65 px-3 py-2 text-xs">
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-[#132a2e]">{{ $room->student_name }} · <span class="text-[#2c7e6d]">{{ $room->room_code }}</span></p>
                                    <p class="truncate text-[11px] text-[#5a7475]">{{ $room->topic }}</p>
                                </div>
                                <button type="button" data-quick-join="{{ $room->room_code }}"
                                    class="shrink-0 rounded-lg bg-[#2c7e6d] px-2.5 py-1.5 text-[11px] font-extrabold text-white transition hover:bg-[#1d5d50]">
                                    Terima
                                </button>
                            </div>
                        @empty
                            <p class="rounded-xl border border-dashed border-[#c4dad4] px-3 py-4 text-center text-[11px] text-[#5a7475]">
                                Belum ada siswa yang menunggu bimbingan.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="vl-control-foot mt-auto">
                <i class="vl-icon vl-icon-info"></i> Bisa buka 2 tab browser berbeda untuk tes langsung
            </div>
        </aside>
    </div>

    <x-jitsi-student-call :topic="$initialTopic ?: 'Konsultasi Praktikum Sains'" />
</div>
@endsection
