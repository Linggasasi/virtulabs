@extends('layouts.admin')

@section('title', 'Ruang Jitsi · '.$call->caller_name)

@section('admin-content')
    <section class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <a href="{{ route('admin.jitsi.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">← Kembali ke antrean panggilan</a>
                <h1 class="mt-1.5 text-2xl font-bold text-slate-950">Konsultasi Live · {{ $call->caller_name }}</h1>
                <p class="mt-0.5 text-xs text-slate-600">
                    Topik: <strong>{{ $call->topic }}</strong>
                    @if ($call->notes)
                        · Catatan: {{ $call->notes }}
                    @endif
                </p>
                <p class="mt-1 font-mono text-[11px] text-slate-500">Room: {{ $call->room_name }} · Call ID: {{ $call->call_id }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="https://{{ $jitsiDomain }}/{{ $call->room_name }}" target="_blank" rel="noopener noreferrer"
                    class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    Buka di Tab Baru ↗
                </a>
                <button type="button" id="adminEndJitsiBtn"
                    class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-rose-700">
                    Akhiri Sesi Panggilan
                </button>
            </div>
        </div>

        <div id="adminJitsiContainer" class="h-[580px] w-full overflow-hidden rounded-2xl border border-slate-800 bg-[#0f1d20] shadow-lg"></div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('adminJitsiContainer');
            const endBtn = document.getElementById('adminEndJitsiBtn');
            const domain = @json($jitsiDomain);
            const roomName = @json($call->room_name);
            const displayName = @json(auth()->user()->name.' (Admin)');
            const endUrl = @json(route('admin.jitsi.end', $call));
            const indexUrl = @json(route('admin.jitsi.index'));
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            let api = null;

            const endSession = async () => {
                try {
                    await fetch(endUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    });
                } catch (_) {}
                if (api) {
                    try { api.dispose(); } catch (_) {}
                }
                window.location.href = indexUrl;
            };

            const mount = () => {
                if (typeof window.JitsiMeetExternalAPI === 'function') {
                    api = new window.JitsiMeetExternalAPI(domain, {
                        roomName,
                        width: '100%',
                        height: 580,
                        parentNode: container,
                        userInfo: { displayName },
                        configOverwrite: {
                            prejoinPageEnabled: false,
                            disableDeepLinking: true,
                        },
                        interfaceConfigOverwrite: {
                            SHOW_JITSI_WATERMARK: false,
                        },
                    });
                    api.addListener('readyToClose', endSession);
                } else {
                    const iframe = document.createElement('iframe');
                    iframe.src = `https://${domain}/${encodeURIComponent(roomName)}#userInfo.displayName=%22${encodeURIComponent(displayName)}%22`;
                    iframe.allow = 'camera; microphone; fullscreen; display-capture; autoplay';
                    iframe.className = 'h-full w-full border-0';
                    container.appendChild(iframe);
                }
            };

            const script = document.createElement('script');
            script.src = `https://${domain}/external_api.js`;
            script.async = true;
            script.onload = mount;
            script.onerror = mount;
            document.head.appendChild(script);

            endBtn?.addEventListener('click', endSession);
        });
    </script>
@endsection
