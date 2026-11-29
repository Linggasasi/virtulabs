@php
    $isAdministrator = auth()->check()
        && auth()->user()->role === \App\UserRole::Administrator;
    $subjectName = $lab['name'];
@endphp

<section class="mb-7 flex flex-col gap-5 rounded-[20px] border border-[#dce8e1] bg-white p-5 shadow-[0_12px_30px_rgba(24,52,58,0.07)] sm:flex-row sm:items-center sm:justify-between sm:p-6">
    <div class="flex items-start gap-4">
        <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-[#e8f1eb] text-[#347d6d]">
            <i class="vl-icon icon-[hugeicons--video-01] text-xl" aria-hidden="true"></i>
        </span>
        <div>
            <div class="vl-content-kicker">SUBJECT VIDEO CALL</div>
            <h2 class="mt-1 text-lg font-bold text-[#18343a]">Video Call {{ $subjectName }}</h2>
            <p class="mt-1 max-w-xl text-sm leading-relaxed text-[#718482]">
                {{ $activeVideoSession
                    ? 'Ada sesi '.$subjectName.' yang sedang dibuka. Bergabung dengan tutor dan peserta di ruang khusus mata pelajaran ini.'
                    : 'Belum ada sesi aktif. Admin dapat memulai sesi dan siswa dapat bergabung setelah sesi tersedia.' }}
            </p>
            <span class="mt-3 inline-flex items-center gap-2 rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $activeVideoSession ? 'border-[#cde7da] bg-[#edf6f0] text-[#347d6d]' : 'border-[#e2e9f5] bg-[#f5f8ff] text-[#71809b]' }}">
                <span class="size-1.5 rounded-full {{ $activeVideoSession ? 'bg-[#39a47a]' : 'bg-[#98a4b8]' }}"></span>
                {{ $activeVideoSession ? 'IN SESSION' : 'OFFLINE' }}
            </span>
        </div>
    </div>

    @auth
        @if ($isAdministrator || $activeVideoSession)
            <button
                type="button"
                class="vl-button vl-button-primary shrink-0"
                data-open-subject-call
                aria-haspopup="dialog"
                aria-controls="subject-video-call-dialog"
            >
                <i class="vl-icon icon-[hugeicons--video-01]"></i>
                {{ $isAdministrator && ! $activeVideoSession ? 'Start Session' : 'Join Video Call' }}
            </button>
        @else
            <button type="button" class="vl-button vl-button-soft shrink-0" disabled>
                Menunggu sesi tutor
            </button>
        @endif
    @else
        <a href="{{ route('login') }}" class="vl-button vl-button-primary shrink-0">
            Masuk untuk bergabung
        </a>
    @endauth

    @error('session')
        <p class="text-sm font-medium text-[#a93c50]" role="alert">{{ $message }}</p>
    @enderror
</section>

@auth
    @if ($isAdministrator || $activeVideoSession)
        <dialog
            id="subject-video-call-dialog"
            class="m-auto w-[min(92vw,36rem)] max-w-none rounded-3xl border border-[#dce8e1] bg-white p-0 text-[#18343a] shadow-[0_24px_70px_rgba(16,42,49,0.24)] backdrop:bg-[#102a31]/60"
            aria-labelledby="subject-video-call-title"
        >
            <div class="flex items-start justify-between gap-4 border-b border-[#edf2ef] p-5 sm:p-6">
                <div>
                    <p class="vl-content-kicker">VIRTULABS · {{ strtoupper($subjectName) }}</p>
                    <h2 id="subject-video-call-title" class="mt-1 text-xl font-extrabold">Join Subject Video Call</h2>
                    <p class="mt-1 text-sm text-[#718482]">Pilih peran yang diizinkan untuk akun Anda.</p>
                </div>
                <button type="button" class="rounded-xl px-3 py-2 text-sm font-semibold text-[#526e68] hover:bg-[#f5f8ff] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#347d6d]" data-close-subject-call aria-label="Cancel">
                    Cancel
                </button>
            </div>

            <form method="POST" action="{{ route('subject-video-calls.join', $lab['slug']) }}" class="space-y-5 p-5 sm:p-6">
                @csrf
                <label class="block cursor-pointer">
                    <input
                        type="radio"
                        name="role"
                        value="{{ $isAdministrator ? 'tutor' : 'student' }}"
                        class="peer sr-only"
                        required
                    >
                    <span class="flex items-start gap-3 rounded-2xl border border-[#dce8e1] bg-[#fbfdfc] p-4 transition peer-checked:border-[#5c9b88] peer-checked:bg-[#edf6f0] peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#347d6d]">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#347d6d] shadow-sm">
                            <i class="vl-icon {{ $isAdministrator ? 'icon-[hugeicons--briefcase-01]' : 'icon-[hugeicons--student]' }}" aria-hidden="true"></i>
                        </span>
                        <span>
                            <strong class="block text-sm">{{ $isAdministrator ? 'Tutor / Specialist' : 'Student' }}</strong>
                            <span class="mt-1 block text-xs leading-relaxed text-[#718482]">
                                {{ $isAdministrator
                                    ? 'Guide the session, explain concepts, and assist students.'
                                    : 'Join the session, listen, ask questions, and participate.' }}
                            </span>
                        </span>
                    </span>
                </label>

                @error('role')
                    <p class="text-sm font-medium text-[#a93c50]" role="alert">{{ $message }}</p>
                @enderror

                <div class="flex flex-col-reverse gap-2 border-t border-[#edf2ef] pt-4 sm:flex-row sm:justify-end">
                    <button type="button" class="vl-button vl-button-soft" data-close-subject-call>Cancel</button>
                    <button type="submit" class="vl-button vl-button-primary">
                        Continue
                    </button>
                </div>
            </form>
        </dialog>
    @endif
@endauth
