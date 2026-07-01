<?php include APP_PATH . '/views/layout/sidebar.php'; ?>

<style>
.chat-container {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 200px);
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    border: 1px solid var(--surface-variant);
    overflow: hidden;
}

.chat-header {
    padding: 16px 24px;
    background: var(--primary-deep);
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}

.chat-messages {
    flex: 1;
    padding: 24px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 16px;
    background: #f9fafb;
}

.chat-bubble {
    max-width: 80%;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 14px;
    line-height: 1.5;
    position: relative;
    white-space: pre-wrap;
}

.chat-bubble.user {
    align-self: flex-end;
    background: #e5e7eb;
    color: #1f2937;
    border-bottom-right-radius: 4px;
}

.chat-bubble.ai {
    align-self: flex-start;
    background: white;
    border: 1px solid var(--surface-variant);
    color: #374151;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.chat-input-area {
    padding: 16px 24px;
    background: white;
    border-top: 1px solid var(--surface-variant);
    display: flex;
    gap: 12px;
}

.chat-textarea {
    flex: 1;
    resize: none;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    font-family: inherit;
    font-size: 14px;
    min-height: 48px;
    max-height: 120px;
    outline: none;
}

.chat-textarea:focus {
    border-color: var(--primary-deep);
    box-shadow: 0 0 0 2px rgba(6, 78, 59, 0.1);
}

.chat-send-btn {
    background: var(--primary-deep);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 0 20px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
}

.chat-send-btn:hover {
    background: #047857;
}

.chat-send-btn:disabled {
    background: #9ca3af;
    cursor: not-allowed;
}

.typing-indicator {
    display: flex;
    gap: 4px;
    align-items: center;
    padding: 8px 12px;
}

.typing-dot {
    width: 6px;
    height: 6px;
    background: #9ca3af;
    border-radius: 50%;
    animation: typing 1.4s infinite ease-in-out both;
}

.typing-dot:nth-child(1) { animation-delay: -0.32s; }
.typing-dot:nth-child(2) { animation-delay: -0.16s; }

@keyframes typing {
    0%, 80%, 100% { transform: scale(0); }
    40% { transform: scale(1); }
}
</style>

<div class="content-header" style="margin-bottom: 24px;">
    <div>
        <h1 class="page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
        <p class="page-subtitle"><?php echo htmlspecialchars($pageSubtitle); ?></p>
    </div>
</div>

<div class="chat-container">
    <div class="chat-header">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M2 14h2"/><path d="M20 14h2"/><path d="M15 13v2"/><path d="M9 13v2"/></svg>
        Asistente Experto (Uso Interno)
    </div>
    
    <div class="chat-messages" id="chat-messages">
        <div class="chat-bubble ai">¡Hola! Soy tu Asesor Inteligente. Pega aquí los mensajes de tus clientes o pregúntame dudas técnicas sobre nuestros insumos y te ayudaré a elaborar una respuesta comercial y profesional.</div>
    </div>
    
    <div class="chat-input-area">
        <textarea id="chat-input" class="chat-textarea" placeholder="Escribe tu consulta o pega el mensaje de WhatsApp del cliente aquí..." rows="2"></textarea>
        <button id="chat-send" class="chat-send-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('chat-input');
    const sendBtn = document.getElementById('chat-send');
    const messagesContainer = document.getElementById('chat-messages');
    
    let chatHistory = [];

    // Auto-resize textarea
    input.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    sendBtn.addEventListener('click', sendMessage);

    async function sendMessage() {
        const text = input.value.trim();
        if (!text) return;

        // Add user message
        addMessage(text, 'user');
        input.value = '';
        input.style.height = 'auto';
        
        // Disable input while waiting
        input.disabled = true;
        sendBtn.disabled = true;

        // Show typing indicator
        const typingId = showTypingIndicator();

        try {
            const response = await fetch('/api/chat/interno', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    message: text,
                    history: chatHistory.slice(-6) // Send last 6 messages for context
                })
            });

            const data = await response.json();
            
            removeTypingIndicator(typingId);
            
            if (data.reply) {
                addMessage(data.reply, 'ai');
                
                // Save to history
                chatHistory.push({ role: 'user', content: text });
                chatHistory.push({ role: 'assistant', content: data.reply });
            } else {
                addMessage('Error: No se recibió una respuesta válida.', 'ai');
            }

        } catch (error) {
            removeTypingIndicator(typingId);
            addMessage('Error de conexión. Intenta nuevamente.', 'ai');
            console.error('Chat error:', error);
        } finally {
            input.disabled = false;
            sendBtn.disabled = false;
            input.focus();
        }
    }

    function addMessage(text, sender) {
        const div = document.createElement('div');
        div.className = `chat-bubble ${sender}`;
        if (sender === 'ai') {
            div.innerHTML = marked.parse(text);
        } else {
            div.textContent = text;
        }
        messagesContainer.appendChild(div);
        scrollToBottom();
    }

    function showTypingIndicator() {
        const id = 'typing-' + Date.now();
        const div = document.createElement('div');
        div.id = id;
        div.className = 'chat-bubble ai';
        div.innerHTML = `
            <div class="typing-indicator">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        `;
        messagesContainer.appendChild(div);
        scrollToBottom();
        return id;
    }

    function removeTypingIndicator(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
});
</script>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
