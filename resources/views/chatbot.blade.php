@extends('layouts.app')

@section('title', 'Santap Chat - Food Consultation')

@section('content')

<div class="chatbot-page">
    <div class="chatbot-container">

        <div class="chatbot-header">
            <div class="chatbot-avatar">🥗</div>

            <div class="chatbot-info">
                <h2>Santap Assistant</h2>
                <p><span class="online-dot"></span> Online</p>
            </div>
        </div>

        <div class="chatbot-reset-area">
            <form action="{{ route('chatbot.reset') }}" method="POST"
                onsubmit="return confirm('Start a new consultation? Your previous chat history will remain saved.')">
                @csrf

                <button type="submit" class="chatbot-reset-button">
                    ↻ Reset Conversation
                </button>
            </form>
        </div>

        <div class="chatbot-messages" id="chatMessages">

            <div class="chat-date">
                <span>Today</span>
            </div>

            @foreach ($messages as $message)

                <div class="message-row {{ $message->sender === 'user' ? 'user-row' : 'bot-row' }}">

                    @if ($message->sender === 'bot')
                        <div class="message-avatar">🥗</div>
                    @endif

                    <div class="message {{ $message->sender === 'user' ? 'user-message' : 'bot-message' }}">

                        <p>{!! nl2br(e($message->message)) !!}</p>

                        <span class="message-time">
                            {{ $message->sender === 'user' ? 'You' : 'Santap' }}
                            ·
                            {{ $message->created_at->format('H:i') }}
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

        @if (session('santap_chat_step') !== 'completed')

            <form action="{{ route('chatbot.send') }}"
                method="POST"
                class="chatbot-input-area"
                id="chatForm">

                @csrf

                <input
                    type="text"
                    name="message"
                    id="chatInput"
                    placeholder="Type a message..."
                    maxlength="1000"
                    autocomplete="off"
                    required
                >

                <button type="submit" id="sendButton">
                    ➤
                </button>

            </form>

        @else

            <div class="chatbot-input-area" id="completedArea">
                <a href="{{ route('meal-plan.create') }}" class="chatbot-reset-link">
                    Create Your 30-Day Meal Plan
                </a>
            </div>

        @endif

        <div class="chatbot-disclaimer">
            Santap Assistant · Personal Food Recommendations
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chatMessages = document.getElementById('chatMessages');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const sendButton = document.getElementById('sendButton');

    function scrollChatToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function getCurrentTime() {
        return new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        }).format(new Date());
    }

    function createMessageRow(sender, message, time) {

        const row = document.createElement('div');

        row.className = sender === 'user'
            ? 'message-row user-row'
            : 'message-row bot-row';

        if (sender === 'bot') {
            const avatar = document.createElement('div');
            avatar.className = 'message-avatar';
            avatar.textContent = '🥗';
            row.appendChild(avatar);
        }

        const bubble = document.createElement('div');

        bubble.className = sender === 'user'
            ? 'message user-message'
            : 'message bot-message';

        const paragraph = document.createElement('p');
        paragraph.className = 'typing-text';
        paragraph.textContent = message;

        const timeElement = document.createElement('span');
        timeElement.className = 'message-time';
        timeElement.textContent =
            (sender === 'user' ? 'You' : 'Santap') + ' · ' + time;

        bubble.appendChild(paragraph);
        bubble.appendChild(timeElement);

        row.appendChild(bubble);

        return row;
    }

    function createTypingIndicator() {

        const row = document.createElement('div');
        row.className = 'typing-row';
        row.id = 'typingIndicator';

        const avatar = document.createElement('div');
        avatar.className = 'typing-avatar';
        avatar.textContent = '🥗';

        const bubble = document.createElement('div');
        bubble.className = 'typing-bubble';

        for (let i = 0; i < 3; i++) {
            const dot = document.createElement('span');
            dot.className = 'typing-dot';
            bubble.appendChild(dot);
        }

        row.appendChild(avatar);
        row.appendChild(bubble);

        return row;
    }

    function typeBotMessage(message, time) {

        return new Promise(resolve => {

            const row = createMessageRow('bot', '', time);

            chatMessages.appendChild(row);

            const paragraph = row.querySelector('p');
            const timeElement = row.querySelector('.message-time');

            let index = 0;

            const speed = 18;

            function typeCharacter() {

                if (index < message.length) {

                    paragraph.textContent += message.charAt(index);

                    index++;

                    scrollChatToBottom();

                    setTimeout(typeCharacter, speed);

                } else {

                    timeElement.textContent = 'Santap · ' + time;

                    resolve();
                }
            }

            typeCharacter();

        });
    }

    if (chatMessages) {
        scrollChatToBottom();
    }

    if (chatInput) {
        chatInput.focus();
    }

    if (chatForm) {

        chatForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            const message = chatInput.value.trim();

            if (!message) {
                return;
            }

            sendButton.disabled = true;
            chatInput.disabled = true;

            chatMessages.appendChild(
                createMessageRow('user', message, getCurrentTime())
            );

            chatInput.value = '';

            const typingIndicator = createTypingIndicator();

            chatMessages.appendChild(typingIndicator);

            scrollChatToBottom();

            try {

                const response = await fetch(chatForm.action, {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': chatForm.querySelector(
                            'input[name="_token"]'
                        ).value
                    },

                    body: JSON.stringify({
                        message: message
                    })

                });

                const data = await response.json();

                typingIndicator.remove();

                if (!response.ok || !data.success) {
                    throw new Error(
                        data.message || 'An error occurred while sending your message.'
                    );
                }

                await typeBotMessage(data.reply, data.time);

                if (data.completed) {

                    chatForm.outerHTML = `
                        <div class="chatbot-input-area">
                            <a href="{{ route('meal-plan.create') }}"
                                class="chatbot-reset-link">
                                Create Your 30-Day Meal Plan
                            </a>
                        </div>
                    `;

                } else {

                    chatInput.disabled = false;
                    sendButton.disabled = false;
                    chatInput.focus();

                }

                scrollChatToBottom();

            } catch (error) {

                typingIndicator.remove();

                const errorRow = createMessageRow(
                    'bot',
                    error.message || 'Sorry, something went wrong. Please try again.',
                    getCurrentTime()
                );

                chatMessages.appendChild(errorRow);

                chatInput.disabled = false;
                sendButton.disabled = false;
                chatInput.focus();

                scrollChatToBottom();

            }

        });

    }

});
</script>

@endsection