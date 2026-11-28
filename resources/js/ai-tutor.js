export function initializeAiTutor() {
    const widget = document.getElementById('aiTutorWidget');
    if (!widget) {
        return;
    }

    const drawer = document.getElementById('aiTutorDrawer');
    const toggleBtn = document.getElementById('aiTutorToggleBtn');
    const closeBtn = document.getElementById('aiTutorCloseBtn');
    const clearBtn = document.getElementById('aiTutorClearBtn');
    const messagesBox = document.getElementById('aiTutorMessages');
    const contextLabel = document.getElementById('aiTutorContextLabel');
    const form = document.getElementById('aiTutorForm');
    const input = document.getElementById('aiTutorInput');
    const sendBtn = document.getElementById('aiTutorSendBtn');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const history = [];

    const extractPageContext = () => {
        const heading = document.querySelector('.vl-content h1, main h1')?.textContent?.trim() || 'Sains VirtuLabs';
        const theoryNode = document.querySelector('.vl-theory-main') || document.querySelector('.vl-content');
        const rawText = theoryNode?.textContent?.replace(/\s+/g, ' ').trim() || '';
        return {
            title: heading,
            content: rawText.slice(0, 3800),
        };
    };

    const appendFormattedText = (container, text) => {
        const lines = text.split('\n');
        lines.forEach((line, idx) => {
            const p = document.createElement('p');
            p.className = idx > 0 ? 'mt-1.5' : '';

            // Safe inline parsing for **bold** and `code` without innerHTML
            const tokens = line.split(/(\*\*[^*]+\*\*|`[^`]+`)/g);
            tokens.forEach((token) => {
                if (token.startsWith('**') && token.endsWith('**')) {
                    const strong = document.createElement('strong');
                    strong.textContent = token.slice(2, -2);
                    p.appendChild(strong);
                } else if (token.startsWith('`') && token.endsWith('`')) {
                    const code = document.createElement('code');
                    code.className = 'rounded bg-black/10 px-1 py-0.5 font-mono text-[11px]';
                    code.textContent = token.slice(1, -1);
                    p.appendChild(code);
                } else {
                    p.appendChild(document.createTextNode(token));
                }
            });

            container.appendChild(p);
        });
    };

    const addBubble = (role, text) => {
        if (!messagesBox) return null;
        const wrapper = document.createElement('div');
        wrapper.className = role === 'user' ? 'flex justify-end' : 'flex justify-start';

        const bubble = document.createElement('div');
        bubble.className =
            role === 'user'
                ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-gradient-to-br from-[#328876] to-[#23685a] px-3.5 py-2.5 text-white shadow-sm'
                : 'max-w-[88%] rounded-2xl rounded-bl-sm border border-white/90 bg-white/85 px-3.5 py-2.5 text-[#132a2e] shadow-sm';

        appendFormattedText(bubble, text);
        wrapper.appendChild(bubble);
        messagesBox.appendChild(wrapper);
        messagesBox.scrollTop = messagesBox.scrollHeight;
        return wrapper;
    };

    const resetGreeting = () => {
        if (!messagesBox) return;
        history.length = 0;
        messagesBox.textContent = '';
        const ctx = extractPageContext();
        if (contextLabel) contextLabel.textContent = ctx.title;
        addBubble(
            'assistant',
            `Halo! Saya **Asisten AI VirtuLabs**.\nSaya melihat Anda sedang membuka **${ctx.title}**. Anda bisa klik tombol cepat di bawah untuk **merangkum materi**, **menjelaskan rumus**, atau bertanya apa saja!`
        );
    };

    const setOpen = (open) => {
        if (!drawer || !toggleBtn) return;
        drawer.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', String(!open));
        toggleBtn.setAttribute('aria-expanded', String(open));
        if (open) {
            const ctx = extractPageContext();
            if (contextLabel) contextLabel.textContent = ctx.title;
            window.setTimeout(() => input?.focus(), 160);
        }
    };

    toggleBtn?.addEventListener('click', () => {
        setOpen(!drawer?.classList.contains('is-open'));
    });
    document.querySelectorAll('[data-open-ai-tutor]').forEach((btn) => {
        btn.addEventListener('click', () => setOpen(true));
    });
    closeBtn?.addEventListener('click', () => setOpen(false));
    clearBtn?.addEventListener('click', resetGreeting);

    const sendMessage = async (text) => {
        const clean = text.trim();
        if (!clean || !sendBtn) return;

        const ctx = extractPageContext();
        addBubble('user', clean);
        if (input) input.value = '';
        sendBtn.disabled = true;

        const typingNode = addBubble('assistant', 'Sedang menyiapkan penjelasan...');

        try {
            const response = await fetch('/ai-tutor/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    message: clean,
                    context_title: ctx.title,
                    context_content: ctx.content,
                    history: history.slice(-8),
                }),
            });

            const data = await response.json();
            typingNode?.remove();

            if (!response.ok || !data.reply) {
                throw new Error(data.message || 'Gagal menghubungi Asisten AI.');
            }

            history.push({ role: 'user', content: clean });
            history.push({ role: 'assistant', content: data.reply });
            addBubble('assistant', data.reply);
        } catch (err) {
            typingNode?.remove();
            addBubble('assistant', `Maaf, terjadi kendala: ${err.message}`);
        } finally {
            sendBtn.disabled = false;
            input?.focus();
        }
    };

    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        sendMessage(input?.value || '');
    });

    widget.querySelectorAll('[data-ai-prompt]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const prompt = btn.getAttribute('data-ai-prompt') || '';
            sendMessage(prompt);
        });
    });

    resetGreeting();
}
