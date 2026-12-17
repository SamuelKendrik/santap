@extends('layouts.app')

@section('title', 'Customer Support - Santap')

@section('content')
<div class="support-page">

    <div class="support-heading">
        <div>
            <span class="support-eyebrow">SANTAP CUSTOMER CARE</span>
            <h1>Help Center</h1>
            <p>
                Have an issue or a question? The Santap team is ready to help.
            </p>
        </div>

        <a href="{{ route('support.create') }}" class="support-primary-btn">
            <span>＋</span> Create Support Ticket
        </a>
    </div>

    @if(session('success'))
        <div class="support-alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="support-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($tickets->isEmpty())

        <div class="support-empty">
            <div class="support-empty-icon">💬</div>

            <h2>No Conversations Yet</h2>

            <p>
                You don't have any support tickets yet.
                If you need assistance, create a new ticket and the Santap team
                will be happy to help.
            </p>

            <a href="{{ route('support.create') }}" class="support-primary-btn">
                Start a Conversation →
            </a>
        </div>

    @else

        <div class="support-ticket-list">

            @foreach($tickets as $ticket)

                <a href="{{ route('support.show', $ticket) }}"
                   class="support-ticket-card">

                    <div class="support-ticket-info">

                        <h3>{{ $ticket->subject }}</h3>

                        <div class="support-ticket-meta">
                            <span>📁 {{ ucfirst($ticket->category) }}</span>

                            <span>
                                📅 {{ $ticket->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <p class="support-ticket-count">
                            💬 {{ $ticket->messages->count() }} messages
                        </p>

                    </div>

                    <span class="support-status {{ $ticket->status }}">
                        @if($ticket->status === 'open')
                            Waiting
                        @elseif($ticket->status === 'in_progress')
                            In Progress
                        @else
                            Resolved
                        @endif
                    </span>

                </a>

            @endforeach

        </div>

    @endif

</div>
@endsection