@extends('layouts.app')

@section('content')
    <div class="grid min-w-0 gap-6 lg:grid-cols-[15rem_minmax(0,1fr)]">
        <aside class="h-fit w-full min-w-0 rounded-2xl border border-slate-200 bg-white p-3 lg:sticky lg:top-24" aria-label="Navigasi administrator">
            <div class="px-3 py-2">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Administrator</p>
                <p class="mt-1 text-xs text-slate-500">Kelola ruang belajar</p>
            </div>
            <nav class="mt-2 flex w-full min-w-0 max-w-full gap-1 overflow-x-auto lg:flex-col" aria-label="Menu admin">
                <a href="{{ route('admin.dashboard') }}"
                    @class([
                        'shrink-0 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-blue-50 text-blue-800' => request()->routeIs('admin.dashboard'),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs('admin.dashboard'),
                    ])
                    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    Ringkasan
                </a>
                <a href="{{ route('admin.users.index') }}"
                    @class([
                        'shrink-0 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-blue-50 text-blue-800' => request()->routeIs('admin.users.*'),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs('admin.users.*'),
                    ])
                    @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>
                    Pengguna
                </a>
                <a href="{{ route('admin.materials.index') }}"
                    @class([
                        'shrink-0 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-blue-50 text-blue-800' => request()->routeIs('admin.materials.*'),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs('admin.materials.*'),
                    ])
                    @if (request()->routeIs('admin.materials.*')) aria-current="page" @endif>
                    Materi
                </a>
                <a href="{{ route('admin.experiments.index') }}"
                    @class([
                        'shrink-0 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-blue-50 text-blue-800' => request()->routeIs('admin.experiments.*'),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs('admin.experiments.*'),
                    ])
                    @if (request()->routeIs('admin.experiments.*')) aria-current="page" @endif>
                    Eksperimen
                </a>
                <a href="{{ route('admin.jitsi.index') }}"
                    @class([
                        'flex shrink-0 items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-emerald-50 text-emerald-800' => request()->routeIs('admin.jitsi.*'),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs('admin.jitsi.*'),
                    ])
                    @if (request()->routeIs('admin.jitsi.*')) aria-current="page" @endif>
                    <span>Panggilan Jitsi</span>
                    <span id="adminJitsiNavBadge" class="hidden rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-extrabold text-white">0</span>
                </a>
            </nav>
        </aside>

        <div class="min-w-0">
            @yield('admin-content')
        </div>
    </div>

    <!-- Real-Time Incoming Jitsi Call Queue Overlay for Admin -->
    <div id="adminIncomingJitsiBox" class="fixed bottom-6 left-6 z-[95] hidden w-[min(390px,calc(100vw-32px))] space-y-2.5" aria-live="polite">
        <div class="flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-900/95 px-3.5 py-2 text-xs font-bold text-white shadow-lg backdrop-blur">
            <span class="flex items-center gap-2">
                <span class="size-2.5 animate-ping rounded-full bg-emerald-400"></span>
                Panggilan Masuk (<span id="adminIncomingJitsiCount">0</span>)
            </span>
            <button type="button" id="adminJitsiSoundToggle" class="rounded-lg bg-white/15 px-2.5 py-1 text-[10px] font-bold text-emerald-100 transition hover:bg-white/25">
                🔔 Suara: Aktif
            </button>
        </div>
        <div id="adminIncomingJitsiList" class="max-h-[360px] space-y-2.5 overflow-y-auto pr-1"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const box = document.getElementById('adminIncomingJitsiBox');
            const listEl = document.getElementById('adminIncomingJitsiList');
            const countEl = document.getElementById('adminIncomingJitsiCount');
            const navBadge = document.getElementById('adminJitsiNavBadge');
            const soundBtn = document.getElementById('adminJitsiSoundToggle');
            const pendingUrl = @json(route('admin.jitsi.pending'));
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            let soundEnabled = true;
            let audioUnlocked = false;
            let lastIds = new Set();

            const unlockAudio = () => { audioUnlocked = true; };
            document.addEventListener('pointerdown', unlockAudio, { once: true });

            const playRingTone = () => {
                if (!soundEnabled || !audioUnlocked) return;
                try {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return;
                    const ctx = new AudioCtx();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(660, ctx.currentTime);
                    osc.frequency.setValueAtTime(880, ctx.currentTime + 0.14);
                    gain.gain.setValueAtTime(0.08, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.36);
                } catch (_) {}
            };

            soundBtn?.addEventListener('click', () => {
                soundEnabled = !soundEnabled;
                audioUnlocked = true;
                soundBtn.textContent = soundEnabled ? '🔔 Suara: Aktif' : '🔕 Suara: Senyap';
            });

            const formatWait = (sec) => {
                const m = String(Math.floor(sec / 60)).padStart(2, '0');
                const s = String(sec % 60).padStart(2, '0');
                return `${m}:${s}`;
            };

            const esc = (str) => String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');

            const handleAction = async (action, url) => {
                const body = {};
                if (action === 'reject') {
                    body.reject_reason = 'Admin sedang tidak tersedia saat ini.';
                }
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(body),
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && action === 'accept' && data.room_url) {
                    window.location.href = data.room_url;
                    return;
                }
                await pollPending();
                if (window.location.pathname.includes('/admin/jitsi') && !window.location.pathname.includes('/room')) {
                    window.location.reload();
                }
            };

            document.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-admin-jitsi-action]');
                if (!btn) return;
                btn.disabled = true;
                handleAction(btn.dataset.adminJitsiAction, btn.dataset.url).catch(() => { btn.disabled = false; });
            });

            const pollPending = async () => {
                try {
                    const res = await fetch(pendingUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const payload = await res.json();
                    const calls = payload.calls || [];

                    if (navBadge) {
                        navBadge.textContent = String(calls.length);
                        navBadge.classList.toggle('hidden', calls.length === 0);
                    }
                    if (!box || !listEl || !countEl) return;

                    countEl.textContent = String(calls.length);
                    box.classList.toggle('hidden', calls.length === 0);

                    const currentIds = new Set(calls.map((c) => c.id));
                    const hasNew = calls.some((c) => !lastIds.has(c.id));
                    if (hasNew && calls.length > 0) playRingTone();
                    lastIds = currentIds;

                    listEl.innerHTML = calls.map((c) => `
                        <div class="rounded-2xl border border-white/90 bg-white/95 p-4 shadow-xl backdrop-blur-md">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-slate-900">${esc(c.caller_name)}</p>
                                    <p class="truncate text-[11px] text-slate-500">${esc(c.student_email || `ID #${c.student_id || 'Tamu'}`)}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-amber-100 px-2 py-0.5 font-mono text-[10px] font-bold text-amber-800">${formatWait(c.waiting_seconds)}</span>
                            </div>
                            <p class="mt-2 text-xs font-bold text-emerald-800">${esc(c.topic)}</p>
                            ${c.notes ? `<p class="mt-1 line-clamp-2 text-[11px] text-slate-600">${esc(c.notes)}</p>` : ''}
                            <div class="mt-3 flex gap-2">
                                <button type="button" data-admin-jitsi-action="accept" data-url="${c.accept_url}"
                                    class="flex-1 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-emerald-700">
                                    Terima
                                </button>
                                <button type="button" data-admin-jitsi-action="reject" data-url="${c.reject_url}"
                                    class="flex-1 rounded-xl bg-rose-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-rose-700">
                                    Tolak
                                </button>
                                <button type="button" data-admin-jitsi-action="ignore" data-url="${c.ignore_url}"
                                    class="rounded-xl border border-slate-300 bg-white px-2.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                    Abaikan
                                </button>
                            </div>
                        </div>
                    `).join('');
                } catch (_) {}
            };

            pollPending();
            setInterval(pollPending, 3000);
        });
    </script>
@endsection
