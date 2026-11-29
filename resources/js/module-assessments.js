const root = document.querySelector('[data-module-assessments]');

if (root instanceof HTMLElement) {
    const form = root.querySelector('[data-assessment-form]');
    const feedback = root.querySelector('[data-assessment-feedback]');
    const pretestScore = root.querySelector('[data-pretest-score]');
    const posttestScore = root.querySelector('[data-posttest-score]');
    const pretestButton = root.querySelector('[data-start-assessment="pretest"]');
    const posttestButton = root.querySelector('[data-start-assessment="posttest"]');
    const practiceTab = document.querySelector('[data-mode="practice"]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const state = {
        pretestAvailable: root.dataset.pretestAvailable === 'true',
        pretestCompleted: root.dataset.pretestCompleted === 'true',
        practiceCompleted: root.dataset.practiceCompleted === 'true',
        activeType: null,
        submitting: false,
    };

    const announce = (message) => {
        window.dispatchEvent(new CustomEvent('virtulabs:toast', { detail: { message } }));
    };

    const showFeedback = (message, isError = false) => {
        if (!(feedback instanceof HTMLElement)) return;
        feedback.textContent = message;
        feedback.classList.toggle('is-error', isError);
        feedback.hidden = false;
    };

    const updatePracticeAccess = () => {
        const locked = state.pretestAvailable && !state.pretestCompleted;
        if (practiceTab instanceof HTMLButtonElement) {
            practiceTab.setAttribute('aria-disabled', String(locked));
        }
        root.dataset.pretestCompleted = String(state.pretestCompleted);

        document.querySelectorAll('[data-go-practice]').forEach((button) => {
            if (button instanceof HTMLButtonElement) button.disabled = locked;
        });
    };

    const updatePosttestAccess = () => {
        if (posttestButton instanceof HTMLButtonElement) {
            posttestButton.disabled = !state.pretestCompleted || !state.practiceCompleted;
        }
        if (state.pretestCompleted && !state.practiceCompleted && posttestScore instanceof HTMLElement) {
            posttestScore.textContent = 'Selesaikan praktikum atau tekan tombol selesai di ruang praktik untuk membuka posttest.';
        }
    };

    const makeQuestion = (question, index) => {
        const fieldset = document.createElement('fieldset');
        fieldset.className = 'vl-assessment-question';
        const legend = document.createElement('legend');
        legend.textContent = `${index + 1}. ${question.question_text}`;
        fieldset.append(legend);

        Object.entries(question.options).forEach(([key, text]) => {
            const label = document.createElement('label');
            label.className = 'vl-assessment-option';
            const input = document.createElement('input');
            input.type = 'radio';
            input.name = `answers[${question.id}]`;
            input.value = key;
            input.required = true;
            const answer = document.createElement('span');
            answer.textContent = `${key}. ${text}`;
            label.append(input, answer);
            fieldset.append(label);
        });

        return fieldset;
    };

    const loadAssessment = async (type) => {
        if (!(form instanceof HTMLFormElement)) return;

        state.activeType = type;
        form.hidden = true;
        form.replaceChildren();
        if (feedback instanceof HTMLElement) feedback.hidden = true;
        showFeedback('Memuat soal evaluasi…');

        try {
            const response = await fetch(`${root.dataset.assessmentsUrl}?type=${encodeURIComponent(type)}`, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            const data = await response.json();

            if (!response.ok) throw new Error(data.message ?? 'Soal evaluasi tidak dapat dimuat.');
            if (!data.available || !Array.isArray(data.questions) || data.questions.length === 0) {
                showFeedback('Soal resmi untuk tahap ini belum ditambahkan administrator.');
                return;
            }

            data.questions.forEach((question, index) => form.append(makeQuestion(question, index)));
            const submit = document.createElement('button');
            submit.type = 'submit';
            submit.className = 'vl-button vl-button-primary';
            submit.textContent = type === 'pretest' ? 'Kirim pretest' : 'Kirim posttest';
            form.append(submit);
            form.hidden = false;
            showFeedback(type === 'pretest'
                ? 'Pilih satu jawaban pada setiap soal. Kunci jawaban tidak ditampilkan.'
                : 'Pilih satu jawaban pada setiap soal. Kunci jawaban tidak ditampilkan.');
            form.querySelector('input')?.focus();
        } catch (error) {
            showFeedback(error instanceof Error ? error.message : 'Soal evaluasi tidak dapat dimuat.', true);
        }
    };

    root.querySelectorAll('[data-start-assessment]').forEach((button) => {
        button.addEventListener('click', () => loadAssessment(button.dataset.startAssessment));
    });

    if (form instanceof HTMLFormElement) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (state.submitting || !state.activeType) return;

            const answers = Object.fromEntries(new FormData(form).entries());
            state.submitting = true;
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton instanceof HTMLButtonElement) {
                submitButton.disabled = true;
                submitButton.textContent = 'Memeriksa jawaban…';
            }

            try {
                const response = await fetch(root.dataset.submitUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken ?? '',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ type: state.activeType, answers }),
                });
                const data = await response.json();

                if (!response.ok) throw new Error(data.message ?? 'Jawaban belum dapat disimpan.');

                const scoreLabel = state.activeType === 'pretest' ? pretestScore : posttestScore;
                if (scoreLabel instanceof HTMLElement) {
                    scoreLabel.textContent = `Nilai terbaik: ${data.score}%.`;
                }
                if (state.activeType === 'pretest') {
                    state.pretestCompleted = true;
                    if (pretestButton instanceof HTMLButtonElement) pretestButton.textContent = 'Ulangi pretest';
                    updatePracticeAccess();
                } else {
                    state.practiceCompleted = data.progress.practice_completed;
                    if (posttestButton instanceof HTMLButtonElement) posttestButton.textContent = 'Ulangi posttest';
                }
                updatePosttestAccess();

                showFeedback(data.reward_earned
                    ? 'Luar Biasa! Nilai Pretest & Posttest kamu sempurna (100%)! Kamu mendapatkan +1 Token Gratis untuk bertanya ke AI Agent di semua materi.'
                    : `Evaluasi tersimpan. Nilai terbaik: ${data.score}%.`);
                if (data.reward_earned) {
                    announce('Luar Biasa! Nilai Pretest & Posttest sempurna. Kamu mendapatkan +1 Token AI global.');
                    window.dispatchEvent(new CustomEvent('virtulabs:ai-token-balance-changed'));
                }
                form.hidden = true;
                form.replaceChildren();
                state.activeType = null;
            } catch (error) {
                showFeedback(error instanceof Error ? error.message : 'Jawaban belum dapat disimpan.', true);
                if (submitButton instanceof HTMLButtonElement) {
                    submitButton.disabled = false;
                    submitButton.textContent = 'Coba kirim lagi';
                }
            } finally {
                state.submitting = false;
            }
        });
    }

    updatePracticeAccess();
    updatePosttestAccess();
}
