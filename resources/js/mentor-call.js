const ICE_SERVERS = [
    { urls: 'stun:stun.l.google.com:19302' },
    { urls: 'stun:stun1.l.google.com:19302' },
];

export function initializeMentorCall() {
    const root = document.getElementById('mentorCallRoot');
    if (!root) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const localVideo = document.getElementById('localVideo');
    const localPipBox = document.getElementById('localPipBox');
    const remoteVideo = document.getElementById('remoteVideo');
    const remotePlaceholder = document.getElementById('remotePlaceholder');
    const placeholderTitle = document.getElementById('placeholderTitle');
    const placeholderBody = document.getElementById('placeholderBody');
    const callStatusText = document.getElementById('callStatusText');
    const activeRoomPill = document.getElementById('activeRoomPill');
    const activeRoomCode = document.getElementById('activeRoomCode');
    const copyRoomLinkBtn = document.getElementById('copyRoomLinkBtn');
    const shareGuideBox = document.getElementById('shareGuideBox');
    const mentorQueueList = document.getElementById('mentorQueueList');

    const startCallForm = document.getElementById('startCallForm');
    const joinCallForm = document.getElementById('joinCallForm');
    const joinRoomInput = document.getElementById('joinRoomInput');
    const toggleMicBtn = document.getElementById('toggleMicBtn');
    const toggleCamBtn = document.getElementById('toggleCamBtn');
    const shareScreenBtn = document.getElementById('shareScreenBtn');
    const endCallBtn = document.getElementById('endCallBtn');

    const tabButtons = [...root.querySelectorAll('[data-call-tab]')];
    const tabPanels = [...root.querySelectorAll('[data-call-panel]')];

    let pc = null;
    let localStream = null;
    let screenStream = null;
    let roomCode = null;
    let role = null;
    let pollTimer = null;
    let queueTimer = null;
    let remoteDescriptionSet = false;
    let processedIceCount = 0;

    const showToast = (msg) => {
        const node = document.getElementById('vlToast');
        if (!node) return;
        node.textContent = msg;
        node.classList.add('is-visible');
        window.clearTimeout(showToast.timer);
        showToast.timer = window.setTimeout(() => node.classList.remove('is-visible'), 3200);
    };

    const switchTab = (targetTab) => {
        tabButtons.forEach((btn) => {
            const active = btn.dataset.callTab === targetTab;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', String(active));
        });
        tabPanels.forEach((panel) => {
            panel.hidden = panel.dataset.callPanel !== targetTab;
        });
    };

    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => switchTab(btn.dataset.callTab));
    });

    const setStatus = (text, title = null, body = null) => {
        if (callStatusText) callStatusText.textContent = text;
        if (title && placeholderTitle) placeholderTitle.textContent = title;
        if (body && placeholderBody) placeholderBody.textContent = body;
    };

    const setControlsEnabled = (enabled) => {
        [toggleMicBtn, toggleCamBtn, shareScreenBtn, endCallBtn].forEach((btn) => {
            if (btn) btn.disabled = !enabled;
        });
    };

    const api = async (url, options = {}) => {
        const response = await fetch(url, {
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            ...options,
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            throw new Error(data.message || 'Terjadi kesalahan koneksi.');
        }
        return data;
    };

    const acquireMedia = async () => {
        if (localStream) {
            return localStream;
        }
        try {
            localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
        } catch (_) {
            try {
                localStream = await navigator.mediaDevices.getUserMedia({ video: false, audio: true });
                showToast('Kamera tidak tersedia, melanjutkan dengan audio saja.');
            } catch (err) {
                throw new Error('Izinkan akses kamera atau mikrofon di browser Anda untuk memulai video call.');
            }
        }
        if (localVideo) {
            localVideo.srcObject = localStream;
        }
        localPipBox?.classList.remove('hidden');
        return localStream;
    };

    const createPeer = (currentRoom, currentRole) => {
        pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });
        remoteDescriptionSet = false;
        processedIceCount = 0;

        if (localStream) {
            localStream.getTracks().forEach((track) => pc.addTrack(track, localStream));
        }

        pc.ontrack = (event) => {
            if (remoteVideo && event.streams[0]) {
                remoteVideo.srcObject = event.streams[0];
                remotePlaceholder?.classList.add('hidden');
                setStatus('TERHUBUNG');
            }
        };

        pc.onicecandidate = async (event) => {
            if (!event.candidate || !currentRoom) return;
            try {
                await api(`/mentor-call/rooms/${encodeURIComponent(currentRoom)}/signal`, {
                    method: 'POST',
                    body: JSON.stringify({
                        role: currentRole,
                        candidate: event.candidate.toJSON(),
                    }),
                });
            } catch (_) {
                // Ignore transient candidate failures
            }
        };

        pc.onconnectionstatechange = () => {
            if (!pc) return;
            if (pc.connectionState === 'connected') {
                setStatus('TERHUBUNG');
                remotePlaceholder?.classList.add('hidden');
            } else if (pc.connectionState === 'disconnected' || pc.connectionState === 'failed') {
                setStatus('TERPUTUS', 'Koneksi Terputus', 'Sesi terputus atau lawan bicara menutup panggilan.');
                remotePlaceholder?.classList.remove('hidden');
            }
        };

        return pc;
    };

    const startPolling = () => {
        window.clearInterval(pollTimer);
        pollTimer = window.setInterval(async () => {
            if (!roomCode || !pc) return;
            try {
                const { room } = await api(`/mentor-call/rooms/${encodeURIComponent(roomCode)}`);
                if (room.status === 'ended') {
                    cleanupCall(false);
                    setStatus('SELESAI', 'Panggilan Berakhir', 'Sesi bimbingan telah diakhiri.');
                    showToast('Panggilan telah diakhiri.');
                    return;
                }

                if (role === 'caller' && room.answer_sdp && !remoteDescriptionSet) {
                    await pc.setRemoteDescription(new RTCSessionDescription(JSON.parse(room.answer_sdp)));
                    remoteDescriptionSet = true;
                    setStatus('MENYAMBUNGKAN...');
                }

                const incomingIce = role === 'caller' ? room.callee_ice_candidates : room.caller_ice_candidates;
                if (Array.isArray(incomingIce) && remoteDescriptionSet) {
                    while (processedIceCount < incomingIce.length) {
                        const cand = incomingIce[processedIceCount++];
                        if (cand) {
                            await pc.addIceCandidate(new RTCIceCandidate(cand)).catch(() => { });
                        }
                    }
                }
            } catch (_) {
                // Keep polling silently
            }
        }, 1800);
    };

    const cleanupCall = (notifyServer = true) => {
        window.clearInterval(pollTimer);
        pollTimer = null;

        if (notifyServer && roomCode) {
            api(`/mentor-call/rooms/${encodeURIComponent(roomCode)}/end`, { method: 'POST' }).catch(() => { });
        }

        if (pc) {
            pc.close();
            pc = null;
        }
        if (screenStream) {
            screenStream.getTracks().forEach((t) => t.stop());
            screenStream = null;
        }
        if (localStream) {
            localStream.getTracks().forEach((t) => t.stop());
            localStream = null;
        }
        if (localVideo) localVideo.srcObject = null;
        if (remoteVideo) remoteVideo.srcObject = null;

        localPipBox?.classList.add('hidden');
        remotePlaceholder?.classList.remove('hidden');
        activeRoomPill?.classList.add('hidden');
        activeRoomPill?.classList.remove('flex');
        shareGuideBox?.classList.add('hidden');
        setControlsEnabled(false);
        if (toggleMicBtn) toggleMicBtn.textContent = 'Mic Aktif';
        if (toggleCamBtn) toggleCamBtn.textContent = 'Kamera Aktif';
        roomCode = null;
        role = null;
    };

    startCallForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        try {
            cleanupCall(false);
            setStatus('MENYIAPKAN KAMERA...');
            await acquireMedia();

            role = 'caller';
            const tempPc = createPeer('', 'caller');
            const offer = await tempPc.createOffer();
            await tempPc.setLocalDescription(offer);

            const { room } = await api('/mentor-call/rooms', {
                method: 'POST',
                body: JSON.stringify({
                    student_name: document.getElementById('callerName')?.value?.trim() || '',
                    topic: document.getElementById('callTopic')?.value?.trim() || 'Konsultasi Sains',
                    notes: document.getElementById('callNotes')?.value?.trim() || '',
                    offer_sdp: JSON.stringify(offer),
                }),
            });

            roomCode = room.room_code;
            pc.onicecandidate = async (e) => {
                if (!e.candidate || !roomCode) return;
                await api(`/mentor-call/rooms/${encodeURIComponent(roomCode)}/signal`, {
                    method: 'POST',
                    body: JSON.stringify({ role: 'caller', candidate: e.candidate.toJSON() }),
                }).catch(() => { });
            };

            if (activeRoomCode) activeRoomCode.textContent = roomCode;
            activeRoomPill?.classList.remove('hidden');
            activeRoomPill?.classList.add('flex');
            shareGuideBox?.classList.remove('hidden');
            setControlsEnabled(true);
            setStatus(
                'MENUNGGU MENTOR',
                `Menunggu Mentor (${roomCode})`,
                'Klik "Salin Link" di atas untuk dikirim ke mentor, atau mentor bisa klik Terima di tab Saya Mentor.'
            );
            showToast(`Ruang ${roomCode} siap. Bagikan link ke mentor Anda.`);
            startPolling();
        } catch (err) {
            setStatus('SIAP TERHUBUNG');
            showToast(err.message);
        }
    });

    const joinRoom = async (codeToJoin) => {
        const cleanCode = codeToJoin.trim().toUpperCase();
        if (!cleanCode) {
            showToast('Masukkan kode ruang terlebih dahulu.');
            return;
        }
        try {
            cleanupCall(false);
            setStatus('MEMERIKSA RUANG...');
            const { room } = await api(`/mentor-call/rooms/${encodeURIComponent(cleanCode)}`);
            if (room.status === 'ended' || !room.offer_sdp) {
                throw new Error('Ruang panggilan tidak tersedia atau sudah berakhir.');
            }

            await acquireMedia();
            roomCode = room.room_code;
            role = 'callee';
            createPeer(roomCode, 'callee');

            await pc.setRemoteDescription(new RTCSessionDescription(JSON.parse(room.offer_sdp)));
            remoteDescriptionSet = true;

            if (Array.isArray(room.caller_ice_candidates)) {
                for (const cand of room.caller_ice_candidates) {
                    processedIceCount++;
                    if (cand) {
                        await pc.addIceCandidate(new RTCIceCandidate(cand)).catch(() => { });
                    }
                }
            }

            const answer = await pc.createAnswer();
            await pc.setLocalDescription(answer);
            await api(`/mentor-call/rooms/${encodeURIComponent(roomCode)}/signal`, {
                method: 'POST',
                body: JSON.stringify({
                    role: 'callee',
                    answer_sdp: JSON.stringify(answer),
                }),
            });

            if (activeRoomCode) activeRoomCode.textContent = roomCode;
            activeRoomPill?.classList.remove('hidden');
            activeRoomPill?.classList.add('flex');
            setControlsEnabled(true);
            setStatus('MENYAMBUNGKAN...', `Menyambungkan ke ${room.student_name}...`, room.topic);
            startPolling();
        } catch (err) {
            setStatus('SIAP TERHUBUNG');
            showToast(err.message);
        }
    };

    joinCallForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        joinRoom(joinRoomInput?.value || '');
    });

    mentorQueueList?.addEventListener('click', (event) => {
        const btn = event.target instanceof Element ? event.target.closest('[data-quick-join]') : null;
        if (!btn) return;
        const code = btn.getAttribute('data-quick-join') || '';
        if (joinRoomInput) joinRoomInput.value = code;
        joinRoom(code);
    });

    const renderQueue = (rooms) => {
        if (!mentorQueueList) return;
        mentorQueueList.textContent = '';

        if (!rooms.length) {
            const empty = document.createElement('p');
            empty.className = 'rounded-xl border border-dashed border-[#c4dad4] px-3 py-4 text-center text-[11px] text-[#5a7475]';
            empty.textContent = 'Belum ada siswa yang menunggu bimbingan.';
            mentorQueueList.appendChild(empty);
            return;
        }

        rooms.forEach((room) => {
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between gap-2 rounded-xl border border-white/85 bg-white/65 px-3 py-2 text-xs';

            const info = document.createElement('div');
            info.className = 'min-w-0';

            const title = document.createElement('p');
            title.className = 'truncate font-bold text-[#132a2e]';
            title.textContent = `${room.student_name} · `;
            const codeSpan = document.createElement('span');
            codeSpan.className = 'text-[#2c7e6d]';
            codeSpan.textContent = room.room_code;
            title.appendChild(codeSpan);

            const topic = document.createElement('p');
            topic.className = 'truncate text-[11px] text-[#5a7475]';
            topic.textContent = room.topic;

            info.appendChild(title);
            info.appendChild(topic);

            const acceptBtn = document.createElement('button');
            acceptBtn.type = 'button';
            acceptBtn.setAttribute('data-quick-join', room.room_code);
            acceptBtn.className = 'shrink-0 rounded-lg bg-[#2c7e6d] px-2.5 py-1.5 text-[11px] font-extrabold text-white transition hover:bg-[#1d5d50]';
            acceptBtn.textContent = 'Terima';

            row.appendChild(info);
            row.appendChild(acceptBtn);
            mentorQueueList.appendChild(row);
        });
    };

    queueTimer = window.setInterval(async () => {
        try {
            const { rooms } = await api('/mentor-call/pending');
            renderQueue(rooms || []);
        } catch (_) {
            // Ignore transient queue polling errors
        }
    }, 4000);

    toggleMicBtn?.addEventListener('click', () => {
        if (!localStream) return;
        const audioTracks = localStream.getAudioTracks();
        const nextEnabled = !(audioTracks[0]?.enabled ?? true);
        audioTracks.forEach((t) => { t.enabled = nextEnabled; });
        toggleMicBtn.textContent = nextEnabled ? 'Mic Aktif' : 'Mic Dimatikan';
    });

    toggleCamBtn?.addEventListener('click', () => {
        if (!localStream) return;
        const videoTracks = localStream.getVideoTracks();
        const nextEnabled = !(videoTracks[0]?.enabled ?? true);
        videoTracks.forEach((t) => { t.enabled = nextEnabled; });
        toggleCamBtn.textContent = nextEnabled ? 'Kamera Aktif' : 'Kamera Mati';
    });

    shareScreenBtn?.addEventListener('click', async () => {
        if (!pc || !localStream) return;
        try {
            screenStream = await navigator.mediaDevices.getDisplayMedia({ video: true });
            const screenTrack = screenStream.getVideoTracks()[0];
            const sender = pc.getSenders().find((s) => s.track?.kind === 'video');
            if (sender && screenTrack) {
                await sender.replaceTrack(screenTrack);
                if (localVideo) localVideo.srcObject = screenStream;
                screenTrack.onended = async () => {
                    const camTrack = localStream?.getVideoTracks()[0];
                    if (camTrack && sender) {
                        await sender.replaceTrack(camTrack);
                        if (localVideo) localVideo.srcObject = localStream;
                    }
                };
                showToast('Berbagi layar simulasi aktif.');
            }
        } catch (_) {
            showToast('Berbagi layar dibatalkan.');
        }
    });

    copyRoomLinkBtn?.addEventListener('click', async () => {
        if (!roomCode) return;
        const url = `${window.location.origin}/mentor-call?room=${encodeURIComponent(roomCode)}`;
        try {
            await navigator.clipboard.writeText(url);
            showToast('Link undangan video call disalin.');
        } catch (_) {
            showToast(`Kode ruang: ${roomCode}`);
        }
    });

    endCallBtn?.addEventListener('click', () => {
        cleanupCall(true);
        setStatus('SIAP TERHUBUNG', 'Panggilan Diakhiri', 'Anda dapat membuat ruang baru atau bergabung ke ruang lain.');
        showToast('Sesi video call selesai.');
    });

    const initialRoom = root.dataset.initialRoom?.trim();
    if (initialRoom) {
        switchTab('mentor');
        setStatus('SIAP GABUNG', `Undangan Ruang ${initialRoom}`, 'Klik tombol "Gabung" di panel kanan untuk menerima panggilan siswa.');
        showToast(`Kode ${initialRoom} siap. Klik "Gabung" untuk terhubung.`);
    }

    window.addEventListener('beforeunload', () => {
        window.clearInterval(queueTimer);
        if (roomCode) {
            navigator.sendBeacon(`/mentor-call/rooms/${encodeURIComponent(roomCode)}/end`);
        }
    });
}
