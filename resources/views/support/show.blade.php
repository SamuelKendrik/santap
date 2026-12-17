@extends('layouts.app')

@section('title', $ticket->subject . ' - Customer Support')

@section('content')
<div class="support-page">

    <a href="{{ route('support.index') }}" class="support-back-link">
        ← Back to Customer Support
    </a>

    <div class="support-chat-card">

        <div class="support-chat-header">
            <div>
                <span class="support-eyebrow">CUSTOMER SUPPORT</span>
                <h1>{{ $ticket->subject }}</h1>

                <div class="support-ticket-meta">
                    <span>Category: {{ ucfirst($ticket->category) }}</span>

                    <span class="support-status {{ $ticket->status }}">
                        @if($ticket->status === 'open')
                            Waiting
                        @elseif($ticket->status === 'in_progress')
                            In Progress
                        @else
                            Resolved
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="support-chat-messages">

            @forelse($ticket->messages as $message)

                @php
                    $isMine = $message->user_id === auth()->id();
                @endphp

                <div class="support-message-row {{ $isMine ? 'mine' : '' }}">

                    <div class="support-message-content">

                        <span class="support-message-sender">
                            @if($message->sender->role === 'admin')
                                Santap Support
                            @else
                                {{ $isMine ? 'You' : $message->sender->name }}
                            @endif
                        </span>

                        <div class="support-message-bubble">
                            {{ $message->message }}
                        </div>

                        <span class="support-message-time">
                            {{ $message->created_at->format('d M Y, H:i') }}
                        </span>

                    </div>

                </div>

            @empty

                <div class="support-empty">
                    <p>No messages in this conversation yet.</p>
                </div>

            @endforelse

        </div>

        @if($ticket->status !== 'resolved')

            <form
                action="{{ route('support.reply', $ticket) }}"
                method="POST"
                class="support-chat-form"
            >
                @csrf

                <div class="support-field">
                    <label for="message">Reply to Message</label>

                    <textarea
                        id="message"
                        name="message"
                        rows="3"
                        placeholder="Write your message here..."
                        required
                    >{{ old('message') }}</textarea>

                    @error('message')
                        <span class="support-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="support-form-actions">
                    <button type="submit" class="support-primary-btn">
                        Send Message →
                    </button>
                </div>

            </form>

        @else

            <div class="support-chat-closed">
                <p>This conversation has been resolved. You can no longer send messages.</p>
            </div>

        @endif

    </div>

</div>
@endsection