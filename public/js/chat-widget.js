document.addEventListener('DOMContentLoaded', () => {
    // Inyectar HTML del widget si no existe
    if (!document.getElementById('dompla-chat-widget')) {
        const widgetHTML = `
            <div class="chat-widget-container" id="dompla-chat-widget">
                <div class="chat-widget-window" id="dompla-chat-window">
                    <div class="chat-widget-header">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M2 14h2"/><path d="M20 14h2"/><path d="M15 13v2"/><path d="M9 13v2"/></svg>
                            Asistente Dompla
                        </div>
                        <button class="chat-widget-close" id="dompla-chat-close">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>
                    <div class="chat-widget-messages" id="dompla-chat-messages">
                        <div class="chat-widget-bubble ai">¡Hola! Soy el asistente virtual de Dompla Insumos. ¿En qué puedo ayudarte hoy?</div>
                    </div>
                    <div class="chat-widget-input-area">
                        <input type="text" id="dompla-chat-input" class="chat-widget-input" placeholder="Escribe tu mensaje...">
                        <button id="dompla-chat-send" class="chat-widget-send">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        </button>
                    </div>
                </div>
                <div class="chat-widget-button" id="dompla-chat-toggle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', widgetHTML);
    }

    const toggleBtn = document.getElementById('dompla-chat-toggle');
    const closeBtn = document.getElementById('dompla-chat-close');
    const chatWindow = document.getElementById('dompla-chat-window');
    const input = document.getElementById('dompla-chat-input');
    const sendBtn = document.getElementById('dompla-chat-send');
    const messagesContainer = document.getElementById('dompla-chat-messages');
    
    let chatHistory = [];
    let isOpen = false;

    toggleBtn.addEventListener('click', () => {
        isOpen = !isOpen;
        if (isOpen) {
            chatWindow.classList.add('open');
            input.focus();
        } else {
            chatWindow.classList.remove('open');
        }
    });

    closeBtn.addEventListener('click', () => {
        isOpen = false;
        chatWindow.classList.remove('open');
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendMessage();
        }
    });

    sendBtn.addEventListener('click', sendMessage);

    async function sendMessage() {
        const text = input.value.trim();
        if (!text) return;

        addMessage(text, 'user');
        input.value = '';
        input.disabled = true;
        sendBtn.disabled = true;

        const typingId = showTypingIndicator();

        try {
            const response = await fetch('/api/chat/publico', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    message: text,
                    history: chatHistory.slice(-4) // Solo 4 mensajes de contexto
                })
            });

            const data = await response.json();
            removeTypingIndicator(typingId);
            
            if (data.reply) {
                addMessage(data.reply, 'ai');
                chatHistory.push({ role: 'user', content: text });
                chatHistory.push({ role: 'assistant', content: data.reply });
            } else {
                addMessage('Lo siento, en este momento no puedo procesar tu solicitud. Por favor, contáctanos vía WhatsApp.', 'ai');
            }
        } catch (error) {
            removeTypingIndicator(typingId);
            addMessage('Error de conexión. Intenta de nuevo más tarde.', 'ai');
        } finally {
            input.disabled = false;
            sendBtn.disabled = false;
            input.focus();
        }
    }

    function addMessage(text, sender) {
        const div = document.createElement('div');
        div.className = `chat-widget-bubble ${sender}`;
        
        if (sender === 'ai') {
            let htmlText = text.replace(/\[([\s\S]+?)\]\s*\(([\s\S]+?)\)/g, function(match, label, url) {
                // Remove any newlines or spaces inside the URL itself just in case
                url = url.replace(/\s+/g, '');
                if (url.includes('wa.me')) {
                    let context = "Hola, vengo del Asistente Virtual en la página web. Este es el resumen de mi consulta:\n\n";
                    chatHistory.forEach(msg => {
                        context += (msg.role === 'user' ? 'Yo: ' : 'Asistente: ') + msg.content + "\n";
                    });
                    let encodedContext = encodeURIComponent(context);
                    url = url + (url.includes('?') ? '&' : '?') + "text=" + encodedContext;
                }
                return `<a href="${url}" target="_blank" style="color: #2d5016; font-weight: bold; text-decoration: underline;">${label}</a>`;
            });
            htmlText = htmlText.replace(/\n/g, '<br>');
            htmlText = htmlText.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
            div.innerHTML = htmlText;
        } else {
            div.textContent = text;
        }
        
        messagesContainer.appendChild(div);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function showTypingIndicator() {
        const id = 'typing-' + Date.now();
        const div = document.createElement('div');
        div.id = id;
        div.className = 'chat-widget-bubble ai';
        div.innerHTML = `
            <div class="chat-widget-typing">
                <div class="chat-widget-dot"></div>
                <div class="chat-widget-dot"></div>
                <div class="chat-widget-dot"></div>
            </div>
        `;
        messagesContainer.appendChild(div);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        return id;
    }

    function removeTypingIndicator(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }
});
