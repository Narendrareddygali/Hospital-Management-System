{{-- AI Health Assistant Chat Widget --}}
<div id="chatWidget">
    <button class="chat-toggle" onclick="toggleChat()" title="AI Health Assistant">💬</button>

    <div class="chat-modal" id="chatModal">
        <div class="chat-head">
            <div class="chat-bot-info">
                <div class="chat-bot-avatar">🤖</div>
                <div>
                    <div class="chat-bot-name">MediBot AI</div>
                    <div class="chat-bot-status">
                        <span class="pulse-dot" style="background:#4ade80;width:6px;height:6px"></span>
                        Always available
                    </div>
                </div>
            </div>
            <button class="chat-close" onclick="toggleChat()">✕</button>
        </div>

        <div class="chat-messages" id="chatMessages">
            <div class="chat-msg bot">
                👋 Hello! I'm MediBot, your AI health assistant. How can I help you today? You can ask about symptoms, find hospitals, or book a doctor.
            </div>
        </div>

        <div class="chat-footer">
            <input class="chat-input" id="chatInput" placeholder="Describe your symptoms..."
                   onkeydown="if(event.key==='Enter') sendChat()">
            <button class="chat-send" onclick="sendChat()">➤</button>
        </div>
    </div>
</div>
