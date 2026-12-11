(() => {
  document.querySelectorAll('[data-nayon-chatbot]').forEach((root) => {
    const launcher = root.querySelector('.nac-launcher');
    const win = root.querySelector('.nac-window');
    const closeBtn = root.querySelector('.nac-close');
    const msgBox = root.querySelector('.nac-messages');
    const form = root.querySelector('.nac-form');
    const input = root.querySelector('.nac-input');
    const chips = root.querySelectorAll('.nac-chip');
    const history = [];

    if (launcher && win) {
      launcher.addEventListener('click', () => win.classList.toggle('open'));
    }
    if (closeBtn && win) {
      closeBtn.addEventListener('click', () => win.classList.remove('open'));
    }

    function addBubble(text, role) {
      const div = document.createElement('div');
      div.className = `nac-msg ${role}`;
      div.textContent = text;
      msgBox.appendChild(div);
      msgBox.scrollTop = msgBox.scrollHeight;
      return div;
    }

    function localSmartReply(q) {
      const s = q.toLowerCase();
      const title = document.title || 'this website';
      const customCtx = (document.getElementById('ctxInput') && document.getElementById('ctxInput').value) || '';
      if (s.includes('price') || s.includes('plan') || s.includes('cost')) {
        return `Pricing for ${title}: Starter is Free for students, Pro Studio is $19/mo (includes OpenAI API assistant & analytics), and Team Scale is $49/mo.`;
      }
      if (s.includes('feature') || s.includes('work') || s.includes('api')) {
        return `${title} features OpenAI Chat Completions integration, WordPress REST API routing, custom system context, and quick-reply engagement chips.`;
      }
      if (s.includes('start') || s.includes('install') || s.includes('wordpress')) {
        return `Copy the "nayon-ai-chatbot" folder into wp-content/plugins/, activate it in WordPress Admin, and optionally paste your OpenAI API key under Settings -> Nayon AI Chatbot.`;
      }
      if (customCtx && (s.includes('about') || s.includes('help') || s.includes('info'))) {
        return `Based on site context: ${customCtx}`;
      }
      return `This is a static website preview using demo replies. The live OpenAI assistant requires the Nayon AI Chatbot WordPress plugin and its server-side setup.`;
    }

    async function sendPrompt(text) {
      addBubble(text, 'user');
      history.push({ role: 'user', content: text });
      const typing = addBubble('Thinking...', 'bot');

      const previewKeyEl = document.getElementById('demoOpenAiKey');
      const previewModelEl = document.getElementById('demoModel');
      const previewCtxEl = document.getElementById('ctxInput');
      const cfg = window.NayonChatbotConfig || null;

      let replyText = '';
      try {
        if (cfg && cfg.endpoint) {
          const res = await fetch(cfg.endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': cfg.nonce || '' },
            body: JSON.stringify({
              message: text,
              history,
              pageContext: document.title
            })
          });
          const data = await res.json();
          replyText = data.reply || localSmartReply(text);
        } else if (previewKeyEl && previewKeyEl.value.trim().startsWith('sk-')) {
          const res = await fetch('https://api.openai.com/v1/chat/completions', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              Authorization: `Bearer ${previewKeyEl.value.trim()}`
            },
            body: JSON.stringify({
              model: (previewModelEl && previewModelEl.value) || 'gpt-4o-mini',
              messages: [
                { role: 'system', content: (previewCtxEl && previewCtxEl.value) || 'You are a helpful website assistant.' },
                ...history.slice(-6)
              ],
              max_tokens: 260
            })
          });
          const data = await res.json();
          replyText = data.choices?.[0]?.message?.content?.trim() || localSmartReply(text);
        } else {
          await new Promise((r) => setTimeout(r, 380));
          replyText = localSmartReply(text);
        }
      } catch (_err) {
        replyText = localSmartReply(text);
      }

      typing.textContent = replyText;
      history.push({ role: 'assistant', content: replyText });
    }

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const text = input.value.trim();
      if (!text) return;
      input.value = '';
      sendPrompt(text);
    });

    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        const q = chip.dataset.q || chip.textContent;
        sendPrompt(q);
      });
    });
  });
})();
