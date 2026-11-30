<div id="aiTutorWidget" class="vl-ai-widget">
    <!-- Chat Drawer -->
    <section id="aiTutorDrawer" aria-hidden="true" aria-label="Asisten AI VirtuLabs" class="vl-ai-drawer">
        <header class="flex items-center justify-between border-b border-[#cde0d9] px-4 py-3.5">
            <div class="flex items-center gap-2.5">
                <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#328876] to-[#23685a] text-sm font-extrabold text-white shadow-sm">
                    AI
                </span>
                <div>
                    <strong class="block font-['Plus_Jakarta_Sans'] text-xs font-extrabold text-[#132a2e]">Asisten Belajar AI</strong>
                    <small id="aiTutorContextLabel" class="block max-w-[200px] truncate text-[10px] font-semibold text-[#2c7e6d]">Siap membantu belajar</small>
                </div>
            </div>
            <div class="flex items-center gap-1.5">
                <button type="button" id="aiTutorClearBtn" title="Mulai ulang chat"
                    class="rounded-lg border border-white/80 bg-white/75 px-2 py-1 text-[10px] font-bold text-[#5a7475] transition hover:bg-white hover:text-[#132a2e]">
                    Reset
                </button>
                <button type="button" id="aiTutorCloseBtn" aria-label="Tutup Asisten AI"
                    class="flex size-7 items-center justify-center rounded-lg border border-white/80 bg-white/75 text-xs font-bold text-[#5a7475] transition hover:bg-white hover:text-[#132a2e]">
                    ✕
                </button>
            </div>
        </header>

        <!-- Messages -->
        <div id="aiTutorMessages" class="flex-1 space-y-3 overflow-y-auto px-4 py-3.5 text-xs leading-relaxed"></div>

        <!-- Quick Prompts -->
        <div class="flex flex-wrap gap-1.5 border-t border-[#dceae4] px-3.5 py-2">
            <button type="button" data-ai-prompt="Rangkum materi yang sedang saya pelajari ini dengan poin-poin singkat."
                class="rounded-full border border-white/90 bg-white/80 px-2.5 py-1 text-[10px] font-bold text-[#24474d] transition hover:bg-[#e2f5ec] hover:text-[#1d5d50]">
                Rangkum materi
            </button>
            <button type="button" data-ai-prompt="Jelaskan rumus utama dari materi ini secara sederhana."
                class="rounded-full border border-white/90 bg-white/80 px-2.5 py-1 text-[10px] font-bold text-[#24474d] transition hover:bg-[#e2f5ec] hover:text-[#1d5d50]">
                Jelaskan rumus
            </button>
            <button type="button" data-ai-prompt="Buatkan 3 soal latihan singkat dari materi ini."
                class="rounded-full border border-white/90 bg-white/80 px-2.5 py-1 text-[10px] font-bold text-[#24474d] transition hover:bg-[#e2f5ec] hover:text-[#1d5d50]">
                3 Soal latihan
            </button>
            <button type="button" data-ai-prompt="Bagaimana cara mempraktikkan konsep ini di simulasi?"
                class="rounded-full border border-white/90 bg-white/80 px-2.5 py-1 text-[10px] font-bold text-[#24474d] transition hover:bg-[#e2f5ec] hover:text-[#1d5d50]">
                Panduan praktik
            </button>
        </div>

        <!-- Input -->
        <form id="aiTutorForm" class="flex items-center gap-2 border-t border-[#cde0d9] bg-white/60 px-3.5 py-3">
            <input id="aiTutorInput" type="text" required maxlength="1000" placeholder="Tanya atau minta rangkum materi..."
                class="vl-glass-input flex-1 px-3 py-2 text-xs outline-none">
            <button type="submit" id="aiTutorSendBtn" class="vl-button vl-button-primary shrink-0 !px-3.5 !py-2 !text-[11px]">
                Kirim
            </button>
        </form>
    </section>

    <!-- Floating Toggle Pill -->
    <button type="button" id="aiTutorToggleBtn" aria-expanded="false" aria-controls="aiTutorDrawer"
        class="vl-button vl-button-primary !rounded-full !px-4 !py-3 !text-xs shadow-xl">
        <i class="vl-icon vl-icon-lightbulb"></i>
        <span>Asisten AI</span>
    </button>
</div>
