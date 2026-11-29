const meeting = document.querySelector('#jitsi-meet');
const status = document.querySelector('#jitsi-status');

if (meeting instanceof HTMLElement && status instanceof HTMLElement) {
    const { domain, roomName, userName, jwt } = meeting.dataset;

    if (!domain || !roomName) {
        status.textContent = 'Konfigurasi ruang video call belum lengkap.';
    } else {
        const script = document.createElement('script');
        script.src = `https://${domain}/external_api.js`;
        script.async = true;

        let api;
        let isLeaving = false;
        const listeners = new Map();

        script.addEventListener('load', () => {
            if (isLeaving) {
                return;
            }

            if (typeof window.JitsiMeetExternalAPI !== 'function') {
                status.textContent = 'Jitsi Meet API tidak tersedia. Periksa domain yang dikonfigurasi.';
                return;
            }

            try {
                const options = {
                    domain,
                    roomName,
                    parentNode: meeting,
                    userInfo: { displayName: userName },
                };

                if (jwt) {
                    options.jwt = jwt;
                }

                api = new window.JitsiMeetExternalAPI(domain, options);
                const addListener = (eventName, listener) => {
                    listeners.set(eventName, listener);
                    api.addListener(eventName, listener);
                };

                addListener('videoConferenceJoined', () => {
                    status.textContent = 'Terhubung ke video call.';
                });
                addListener('videoConferenceLeft', () => {
                    status.textContent = 'Anda telah meninggalkan ruang video call.';
                });
                addListener('readyToClose', () => {
                    status.textContent = 'Anda telah meninggalkan ruang video call.';
                });
                addListener('cameraError', () => {
                    status.textContent = 'Kamera tidak dapat diakses. Periksa izin kamera browser Anda.';
                });
                addListener('micError', () => {
                    status.textContent = 'Mikrofon tidak dapat diakses. Periksa izin mikrofon browser Anda.';
                });
                addListener('errorOccurred', (error) => {
                    console.error('Jitsi reported a meeting error.', error);

                    if (error?.isFatal) {
                        status.textContent = 'Koneksi video call gagal. Periksa koneksi internet lalu coba lagi.';
                    }
                });
                status.textContent = 'Jitsi Meet siap. Izinkan akses kamera dan mikrofon saat diminta.';
            } catch (error) {
                console.error('Unable to initialize the Jitsi meeting.', error);
                status.textContent = 'Jitsi Meet gagal dimulai. Muat ulang halaman atau periksa konfigurasi.';
            }
        });

        script.addEventListener('error', () => {
            status.textContent = 'Jitsi Meet tidak dapat dimuat. Periksa koneksi internet dan domain yang dikonfigurasi.';
        });

        document.head.append(script);
        window.addEventListener('pagehide', () => {
            isLeaving = true;

            if (!api) {
                return;
            }

            listeners.forEach((listener, eventName) => api.removeListener(eventName, listener));
            api.dispose();
            api = null;
        }, { once: true });
    }
}
