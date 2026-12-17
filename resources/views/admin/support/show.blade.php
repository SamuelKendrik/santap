@extends('layouts.admin')

@section('title', 'Support Ticket Details - Santap Admin')

@section('content')
<div class="support-page">

    <a href="{{ route('admin.support.index') }}" class="support-back-link">
        ← Back to Support Tickets
    </a>

    <div class="support-chat-card">

        <div class="support-chat-header">
            <div>
                <span class="support-eyebrow">SANTAP ADMIN PANEL</span>

                <h1>{{ $ticket->subject }}</h1>

                <div class="support-ticket-meta">
                    <span>Customer: {{ $ticket->customer->name }}</span>
                    <span>Email: {{ $ticket->customer->email }}</span>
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
                    $isAdmin = $message->sender->role === 'admin';
                @endphp

                <div class="support-message-row {{ $isAdmin ? 'mine' : '' }}">

                    <div class="support-message-content">

                        <span class="support-message-sender">
                            {{ $isAdmin ? 'Santap Support' : $ticket->customer->name }}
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
                action="{{ route('admin.support.reply', $ticket) }}"
                method="POST"
                class="support-chat-form"
            >
                @csrf

                <div class="support-field">
                    <label for="message">Reply to Customer</label>

                    <textarea
                        id="message"
                        name="message"
                        rows="4"
                        placeholder="Write a reply to the customer..."
                        required
                    >{{ old('message') }}</textarea>

                    @error('message')
                        <span class="support-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="support-form-actions">
                    <button type="submit" class="support-primary-btn">
                        Send Reply →
                    </button>
                </div>
            </form>

        @else

            <div class="support-chat-closed">
                <p>This support ticket has been resolved.</p>
            </div>

        @endif

        <div class="support-admin-status">
            <form
                action="{{ route('admin.support.status', $ticket) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <div class="support-field">
                    <label for="status">Ticket Status</label>

                    <select name="status" id="status">
                        <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>
                            Waiting
                        </option>

                        <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>
                            In Progress
                        </option>

                        <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>
                            Resolved
                        </option>
                    </select>
                </div>

                <div class="support-form-actions">
                    <button type="submit" class="support-primary-btn">
                        Update Status
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection