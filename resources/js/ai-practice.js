const root = document.querySelector('[data-ai-assistant]');

if (root instanceof HTMLElement) {
    const widget = document.querySelector('.vl-ai-widget');
    const toggle = widget?.querySelector('[data-assistant-toggle]');
    const closeButton = root.querySelector('[data-assistant-close]');
    const backdrop = widget?.querySelector('[data-assistant-backdrop]');
    const form = root.querySelector('[data-assistant-form]');
    const questionInput = root.querySelector('[name="question"]');
    const submitButton = root.querySelector('[data-assistant-submit]');
    const submitLabel = root.querySelector('[data-assistant-submit-label]');
    const status = root.querySelector('[data-assistant-status]');
    const quota = root.querySelector('[data-assistant-quota]');
    const messages = root.querySelector('[data-assistant-messages]');
    const badge = widget?.querySelector('[data-assistant-badge]');
    const assessmentLink = root.querySelector('[data-token-assessment-link]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const state = {
        enabled: root.dataset.enabled === 'true',
        usage: null,
        sending: false,
        open: false,
    };

    const setModalOpen = (isOpen) => {
        state.open = isOpen;
        if (!(toggle instanceof HTMLButtonElement)) return;
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Tutup AI Pendamping Praktik' : 'Buka AI Pendamping Praktik');
        if (backdrop instanceof HTMLElement) backdrop.hidden = !isOpen;

        if (isOpen) {
            root.hidden = false;
            document.body.classList.add('vl-ai-modal-open');
            window.requestAnimationFrame(() => {
                root.classList.add('is-open');
                questionInput instanceof HTMLTextAreaElement ? questionInput.focus() : root.focus();
            });
        } else {
            root.classList.remove('is-open');
            document.body.classList.remove('vl-ai-modal-open');
            window.setTimeout(() => {
                if (!state.open) root.hidden = true;
            }, 260);
            toggle.focus();
        }
    };

    toggle?.addEventListener('click', () => setModalOpen(!state.open));
    closeButton?.addEventListener('click', () => setModalOpen(false));
    backdrop?.addEventListener('click', () => setModalOpen(false));
    document.addEventListener('keydown', (event) => {
        if (!state.open) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            setModalOpen(false);
            return;
        }
        if (event.key !== 'Tab') return;

        const focusable = [...root.querySelectorAll('button:not(:disabled), textarea:not(:disabled), a[href], summary')]
            .filter((element) => element instanceof HTMLElement && !element.hidden);
        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last?.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first?.focus();
        }
    });

    const setStatus = (message, isError = false) => {
        if (!(status instanceof HTMLElement)) return;
        status.textContent = message;
        status.classList.toggle('is-error', isError);
    };

    const updateComposer = () => {
        const remaining = state.usage?.total_remaining ?? state.usage?.remaining ?? 0;
        const unavailable = !state.enabled || remaining === 0;
        if (questionInput instanceof HTMLTextAreaElement) questionInput.disabled = unavailable || state.sending;
        if (submitButton instanceof HTMLButtonElement) submitButton.disabled = unavailable || state.sending;
        if (submitLabel instanceof HTMLElement) submitLabel.textContent = state.sending ? 'Memproses…' : 'Kirim pertanyaan';
    };

    const updateUsage = (usage) => {
        state.usage = usage;
        if (quota instanceof HTMLElement && usage) {
            const tokenBalance = usage.global_token_available ?? usage.global_token_balance ?? 0;
            quota.textContent = `Kuota Sesi: ${usage.remaining}/${usage.max_count} · Token Bonus: ${tokenBalance}`;
        }
        const totalRemaining = usage?.total_remaining ?? usage?.remaining ?? 0;
        if (badge instanceof HTMLElement) badge.textContent = String(totalRemaining);
        if (assessmentLink instanceof HTMLElement) assessmentLink.hidden = totalRemaining > 0;
        if (usage?.remaining === 0) {
            const tokenBalance = usage.global_token_available ?? usage.global_token_balance ?? 0;
            if (tokenBalance > 0) {
                setStatus('Kuota sesi habis. Pertanyaan berikutnya akan memakai 1 Token Bonus global.');
            } else {
                setStatus('Kuota sesi dan token bonus habis. Selesaikan pretest dan posttest dengan nilai sempurna untuk memperoleh token gratis.');
            }
        }
        updateComposer();
    };

    const appendMessage = (role, content) => {
        if (!(messages instanceof HTMLElement)) return;
        const article = document.createElement('article');
        article.className = `vl-ai-message ${role === 'assistant' ? 'vl-ai-message-assistant' : 'vl-ai-message-student'}`;
        const heading = document.createElement('strong');
        heading.textContent = role === 'assistant' ? 'AI Pendamping' : 'Kamu';
        const paragraph = document.createElement('p');
        paragraph.textContent = content;
        article.append(heading, paragraph);
        messages.append(article);
        messages.scrollTop = messages.scrollHeight;
    };

    const refreshUsage = async () => {
        const response = await fetch(root.dataset.usageUrl, {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });
        if (!response.ok) throw new Error('Kuota tidak dapat dimuat.');
        const data = await response.json();
        state.enabled = data.enabled && data.material_available;
        updateUsage(data.usage);
        if (!data.material_available) {
            setStatus('Materi untuk modul ini belum tersedia. Minta administrator atau tutor melengkapi materi sebelum menggunakan AI.');
        } else if (!data.enabled) {
            setStatus('AI belum diaktifkan. Administrator perlu mengatur provider, model, dan API key di konfigurasi server.');
        }
        if (data.material_available && data.enabled && data.usage?.total_remaining === 0) {
            setStatus('Kuota sesi dan token bonus habis. Selesaikan pretest dan posttest dengan nilai sempurna untuk memperoleh token gratis.');
        }
        if (messages instanceof HTMLElement && Array.isArray(data.messages)) {
            messages.replaceChildren();
            if (data.messages.length === 0) {
                appendMessage('assistant', 'Silakan tanyakan langkah praktik atau konsep pada modul ini.');
            } else {
                data.messages.forEach((message) => appendMessage(message.role, message.content));
            }
        }
    };

    if (form instanceof HTMLFormElement && questionInput instanceof HTMLTextAreaElement) {
        refreshUsage().catch(() => setStatus('Kuota AI tidak dapat dimuat. Muat ulang halaman untuk mencoba kembali.', true));
        window.addEventListener('virtulabs:ai-token-balance-changed', () => {
            refreshUsage().catch(() => setStatus('Saldo token tidak dapat diperbarui.', true));
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const question = questionInput.value.trim();
            if (!question || state.sending || !state.enabled) return;

            state.sending = true;
            if (state.usage) {
                const optimisticUsage = { ...state.usage };
                if (optimisticUsage.remaining > 0) {
                    optimisticUsage.pending_count += 1;
                    optimisticUsage.remaining = Math.max(0, optimisticUsage.remaining - 1);
                } else {
                    optimisticUsage.global_token_pending_count += 1;
                    optimisticUsage.global_token_available = Math.max(0, optimisticUsage.global_token_available - 1);
                }
                optimisticUsage.total_remaining = Math.max(0, optimisticUsage.total_remaining - 1);
                updateUsage(optimisticUsage);
            }
            setStatus('AI sedang meninjau pertanyaan dan materi praktik…');
            updateComposer();

            try {
                const response = await fetch(root.dataset.messageUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken ?? '',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ question }),
                });
                const data = await response.json();

                if (data.usage) updateUsage(data.usage);

                if (!response.ok) {
                    setStatus(data.message ?? 'Pertanyaan tidak dapat diproses. Silakan coba kembali.', true);
                    return;
                }

                appendMessage('student', question);
                appendMessage('assistant', data.message);
                questionInput.value = '';
                setStatus(data.quota_source === 'global_token'
                    ? 'Pertanyaan menggunakan 1 Token Bonus global.'
                    : data.status === 'out_of_scope'
                        ? 'Pertanyaan di luar cakupan; kesempatan tetap dihitung.'
                        : 'Jawaban berdasarkan materi sesi praktik ini.');
            } catch {
                setStatus('Server tidak dapat dijangkau. Jika AI belum memproses pertanyaan, kuota tidak akan berkurang.', true);
                refreshUsage().catch(() => {});
            } finally {
                state.sending = false;
                updateComposer();
            }
        });
    }
}
