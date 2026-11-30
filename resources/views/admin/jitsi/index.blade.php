@extends('layouts.admin')

@section('title', 'Panggilan Video Jitsi')

@section('admin-content')
    <section class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-emerald-700">Live Mentoring Jitsi Meet</p>
                <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">Antrean &amp; Riwayat Panggilan</h1>
                <p class="mt-1 text-sm text-slate-600">Terima, tolak, atau abaikan panggilan konsultasi masuk dari siswa secara real-time.</p>
            </div>
            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1.5 text-xs font-bold text-emerald-800">
                <span class="size-2 animate-pulse rounded-full bg-emerald-500"></span>
                Polling Real-Time Aktif
            </span>
        </div>

        <!-- Ringing Queue -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                <div>
                    <h2 class="font-semibold text-slate-950">Panggilan Masuk (Menunggu Respon)</h2>
                    <p class="text-xs text-slate-500">Halaman ini juga diperbarui otomatis oleh panel notifikasi admin.</p>
                </div>
                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">{{ $ringingCalls->count() }} menunggu</span>
            </div>

            <div class="mt-4 space-y-3">
                @forelse ($ringingCalls as $call)
                    <div class="flex flex-col gap-3 rounded-xl border border-amber-200 bg-amber-50/60 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900">{{ $call->caller_name }}</span>
                                @if ($call->student?->email)
                                    <span class="text-xs text-slate-500">({{ $call->student->email }})</span>
                                @endif
                                <span class="rounded-full bg-amber-200/80 px-2 py-0.5 font-mono text-[10px] font-bold text-amber-900">{{ $call->room_name }}</span>
                            </div>
                            <p class="mt-1 text-sm font-semibold text-emerald-800">{{ $call->topic }}</p>
                            @if ($call->notes)
                                <p class="mt-0.5 text-xs text-slate-600">{{ $call->notes }}</p>
                            @endif
                            <p class="mt-1 text-[11px] text-slate-500">Masuk {{ $call->created_at?->diffForHumans() }}</p>
                        </div>
                        <div class="flex shrink-0 flex-wrap gap-2">
                            <button type="button" data-admin-jitsi-action="accept" data-url="{{ route('admin.jitsi.accept', $call) }}"
                                class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-emerald-700">
                                Terima
                            </button>
                            <button type="button" data-admin-jitsi-action="reject" data-url="{{ route('admin.jitsi.reject', $call) }}"
                                class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-rose-700">
                                Tolak
                            </button>
                            <button type="button" data-admin-jitsi-action="ignore" data-url="{{ route('admin.jitsi.ignore', $call) }}"
                                class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                Abaikan
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-200 px-4 py-6 text-center text-xs text-slate-500">
                        Belum ada panggilan masuk berstatus menunggu saat ini.
                    </p>
                @endforelse
            </div>
        </div>

        <!-- Active Calls -->
        @if ($activeCalls->isNotEmpty())
            <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-950">Sesi Sedang Berlangsung</h2>
                <div class="mt-3 space-y-2.5">
                    @foreach ($activeCalls as $call)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-100 bg-emerald-50/50 p-3.5">
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $call->caller_name }} · <span class="text-emerald-700">{{ $call->topic }}</span></p>
                                <p class="text-xs text-slate-500">Room: <span class="font-mono">{{ $call->room_name }}</span> · Admin: {{ $call->admin?->name ?? '—' }}</p>
                            </div>
                            <a href="{{ route('admin.jitsi.room', $call) }}" class="rounded-xl bg-emerald-700 px-4 py-2 text-xs font-bold text-white transition hover:bg-emerald-800">
                                Masuk ke Room Jitsi →
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Recent History -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-950">Riwayat Panggilan Terbaru</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Pemanggil</th>
                            <th class="px-4 py-3">Topik</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Admin</th>
                            <th class="px-4 py-3">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($recentCalls as $call)
                            @php
                                $badgeClass = match ($call->status->value) {
                                    'ended' => 'bg-emerald-100 text-emerald-800',
                                    'rejected' => 'bg-rose-100 text-rose-800',
                                    'cancelled' => 'bg-slate-100 text-slate-700',
                                    default => 'bg-amber-100 text-amber-800',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $call->caller_name }}</td>
                                <td class="px-4 py-3">{{ $call->topic }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $badgeClass }}">
                                        {{ $call->status->value }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $call->admin?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $call->created_at?->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada riwayat panggilan Jitsi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
