@props(['experimentId' => null, 'topic' => 'Konsultasi Praktikum Sains'])

<section class="vl-glass mt-6 p-6" id="studentJitsiWidget">
    <div class="flex flex-col gap-3 border-b border-[#cde0d9] pb-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="vl-eyebrow"><span class="vl-eyebrow-line"></span>PANGGILAN ADMIN · JITSI MEET</div>
            <h2 class="mt-1 text-lg font-bold text-[#132a2e]">Panggil Admin / Mentor ke Ruang Jitsi</h2>
            <p class="mt-0.5 text-xs text-[#5a7475]">Mulai panggilan masuk ke dashboard Admin; Anda akan otomatis terhubung ke ruang Jitsi saat Admin menerima.</p>
        </div>
        <span id="sjStatusPill" class="rounded-full bg-[#e2f5ec] px-3 py-1 text-[11px] font-bold text-[#1d5d50]">
            SIAP MEMANGGIL
        </span>
    </div>

    <!-- Step 1: Call Initiation Form -->
    <form id="sjStartForm" class="mt-4 grid gap-3 sm:grid-cols-3">
        <div>
            <label for="sjCallerName" class="mb-1 block text-[11px] font-bold text-[#24474d]">Nama Anda</label>
            <input id="sjCallerName" type="text" value="{{ auth()->user()?->name ?? '' }}" placeholder="Nama siswa"
                class="vl-glass-input w-full px-3 py-2 text-xs outline-none">
        </div>
        <div>
            <label for="sjTopic" class="mb-1 block text-[11px] font-bold text-[#24474d]">Topik Konsultasi</label>
            <input id="sjTopic" type="text" required value="{{ $topic }}"
                class="vl-glass-input w-full px-3 py-2 text-xs outline-none">
        </div>
        <div>
            <label for="sjNotes" class="mb-1 block text-[11px] font-bold text-[#24474d]">Catatan Singkat (Opsional)</label>
            <input id="sjNotes" type="text" placeholder="Bagian yang ingin ditanyakan"
                class="vl-glass-input w-full px-3 py-2 text-xs outline-none">
        </div>
        <div class="sm:col-span-3">
            <button type="submit" id="sjStartBtn" class="vl-button vl-button-primary">
                <i class="vl-icon vl-icon-signal"></i> Panggil Admin via Jitsi Meet
            </button>
        </div>
    </form>

    <!-- Step 2: Waiting for Admin -->
    <div id="sjWaitingBox" hidden class="mt-4 flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50/80 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="flex items-center gap-2 text-sm font-bold text-amber-900">
                <span class="size-2.5 animate-ping rounded-full bg-amber-500"></span>
                Menunggu admin menjawab... (<span id="sjWaitTimer" class="font-mono">00:00</span>)
            </p>
            <p class="mt-1 text-xs text-amber-800">Room Jitsi siap: <code id="sjRoomCode" class="font-mono font-bold">—</code></p>
        </div>
        <button type="button" id="sjCancelBtn" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-rose-700">
            Batalkan Panggilan
        </button>
    </div>

    <!-- Step 3: Notice (Rejected / Missed / Cancelled / Ended) -->
    <div id="sjNoticeBox" hidden class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-900">
        <span id="sjNoticeText">Panggilan berakhir.</span>
        <button type="button" id="sjResetBtn" class="rounded-lg bg-white px-3 py-1.5 font-bold text-rose-800 shadow-sm hover:bg-rose-100">
            Panggil Lagi
        </button>
    </div>

    <!-- Step 4: Active Jitsi Room -->
    <div id="sjRoomBox" hidden class="mt-4 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="text-xs font-bold text-[#1d5d50]">Terhubung dengan <strong id="sjAdminName">Admin</strong> di Jitsi Meet</span>
            <button type="button" id="sjEndBtn" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-rose-700">
                Akhiri Panggilan
            </button>
        </div>
        <div id="sjJitsiContainer" class="h-[480px] w-full overflow-hidden rounded-2xl border border-[#243c41] bg-[#0f1d20]"></div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const startForm = document.getElementById('sjStartForm');
        const startBtn = document.getElementById('sjStartBtn');
        const waitingBox = document.getElementById('sjWaitingBox');
        const noticeBox = document.getElementById('sjNoticeBox');
        const noticeText = document.getElementById('sjNoticeText');
        const roomBox = document.getElementById('sjRoomBox');
        const jitsiContainer = document.getElementById('sjJitsiContainer');
        const statusPill = document.getElementById('sjStatusPill');
        const waitTimerEl = document.getElementById('sjWaitTimer');
        const roomCodeEl = document.getElementById('sjRoomCode');
        const adminNameEl = document.getElementById('sjAdminName');
        const cancelBtn = document.getElementById('sjCancelBtn');
        const resetBtn = document.getElementById('sjResetBtn');
        const endBtn = document.getElementById('sjEndBtn');

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const experimentId = @json($experimentId);
        let activeCall = null;
        let pollTimer = null;
        let waitInterval = null;
        let waitSeconds = 0;
        let jitsiApi = null;

        const stopTimers = () => {
            if (pollTimer) { clearInterval(pollTimer); pollTimer = null; }
            if (waitInterval) { clearInterval(waitInterval); waitInterval = null; }
        };

        const disposeJitsi = () => {
            if (jitsiApi) {
                try { jitsiApi.dispose(); } catch (_) {}
                jitsiApi = null;
            }
            if (jitsiContainer) jitsiContainer.innerHTML = '';
        };

        const resetUi = () => {
            stopTimers();
            disposeJitsi();
            activeCall = null;
            startForm.hidden = false;
            startBtn.disabled = false;
            waitingBox.hidden = true;
            noticeBox.hidden = true;
            roomBox.hidden = true;
            statusPill.textContent = 'SIAP MEMANGGIL';
        };

        const showNotice = (msg) => {
            stopTimers();
            disposeJitsi();
            waitingBox.hidden = true;
            roomBox.hidden = true;
            startForm.hidden = true;
            noticeBox.hidden = false;
            noticeText.textContent = msg;
            statusPill.textContent = 'SELESAI';
        };

        const mountJitsi = (domain, roomName, displayName) => {
            disposeJitsi();
            waitingBox.hidden = true;
            noticeBox.hidden = true;
            startForm.hidden = true;
            roomBox.hidden = false;
            statusPill.textContent = 'TERHUBUNG';

            const startEmbed = () => {
                if (typeof window.JitsiMeetExternalAPI === 'function') {
                    jitsiApi = new window.JitsiMeetExternalAPI(domain, {
                        roomName,
                        width: '100%',
                        height: 480,
                        parentNode: jitsiContainer,
                        userInfo: { displayName },
                        configOverwrite: { prejoinPageEnabled: false, disableDeepLinking: true },
                        interfaceConfigOverwrite: { SHOW_JITSI_WATERMARK: false },
                    });
                    jitsiApi.addListener('readyToClose', () => endBtn?.click());
                } else {
                    const iframe = document.createElement('iframe');
                    iframe.src = `https://${domain}/${encodeURIComponent(roomName)}#userInfo.displayName=%22${encodeURIComponent(displayName)}%22`;
                    iframe.allow = 'camera; microphone; fullscreen; display-capture; autoplay';
                    iframe.className = 'h-full w-full border-0';
                    jitsiContainer.appendChild(iframe);
                }
            };

            if (typeof window.JitsiMeetExternalAPI === 'function') {
                startEmbed();
            } else {
                const script = document.createElement('script');
                script.src = `https://${domain}/external_api.js`;
                script.async = true;
                script.onload = startEmbed;
                script.onerror = startEmbed;
                document.head.appendChild(script);
            }
        };

        const pollStatus = async () => {
            if (!activeCall) return;
            try {
                const res = await fetch(`/jitsi-calls/${activeCall.id}/status`, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();

                if (data.status === 'accepted' && roomBox.hidden) {
                    if (waitInterval) { clearInterval(waitInterval); waitInterval = null; }
                    if (adminNameEl) adminNameEl.textContent = data.admin_name || 'Admin';
                    mountJitsi(data.jitsi_domain || 'meet.jit.si', data.room_name, activeCall.caller_name);
                } else if (data.status === 'rejected') {
                    showNotice(`Panggilan ditolak oleh admin${data.reject_reason ? `: ${data.reject_reason}` : '.'}`);
                } else if (data.status === 'missed') {
                    showNotice('Panggilan tidak terjawab / melewati batas waktu tunggu.');
                } else if (data.status === 'ended') {
                    showNotice('Sesi panggilan telah diakhiri.');
                }
            } catch (_) {}
        };

        startForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            startBtn.disabled = true;
            try {
                const res = await fetch(@json(route('jitsi-calls.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        caller_name: document.getElementById('sjCallerName')?.value || '',
                        topic: document.getElementById('sjTopic')?.value || 'Konsultasi Sains',
                        notes: document.getElementById('sjNotes')?.value || '',
                        experiment_id: experimentId,
                    }),
                });
                const payload = await res.json();
                if (!res.ok) {
                    startBtn.disabled = false;
                    return;
                }
                activeCall = payload.call;
                startForm.hidden = true;
                waitingBox.hidden = false;
                roomCodeEl.textContent = activeCall.room_name;
                statusPill.textContent = 'MENUNGGU ADMIN';

                waitSeconds = 0;
                waitTimerEl.textContent = '00:00';
                waitInterval = setInterval(() => {
                    waitSeconds += 1;
                    const m = String(Math.floor(waitSeconds / 60)).padStart(2, '0');
                    const s = String(waitSeconds % 60).padStart(2, '0');
                    waitTimerEl.textContent = `${m}:${s}`;
                }, 1000);

                pollTimer = setInterval(pollStatus, 2000);
            } catch (_) {
                startBtn.disabled = false;
            }
        });

        cancelBtn?.addEventListener('click', async () => {
            if (!activeCall) return;
            await fetch(`/jitsi-calls/${activeCall.id}/cancel`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            }).catch(() => {});
            showNotice('Panggilan dibatalkan.');
        });

        endBtn?.addEventListener('click', async () => {
            if (!activeCall) return;
            await fetch(`/jitsi-calls/${activeCall.id}/end`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            }).catch(() => {});
            showNotice('Sesi panggilan telah diakhiri.');
        });

        resetBtn?.addEventListener('click', resetUi);
    });
</script>
