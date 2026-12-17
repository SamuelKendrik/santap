@extends('layouts.admin')

@section('title', 'Admin Customer Support - Santap')

@section('content')
<div class="support-page">

    <div class="support-heading">
        <div>
            <span class="support-eyebrow">SANTAP ADMIN PANEL</span>
            <h1>Customer Support</h1>
            <p>
                Manage customer requests and help resolve their issues.
            </p>
        </div>
    </div>

    <div class="support-ticket-list">

        @forelse($tickets as $ticket)

            <a href="{{ route('admin.support.show', $ticket) }}"
               class="support-ticket-card">

                <div class="support-ticket-info">

                    <h3>{{ $ticket->subject }}</h3>

                    <div class="support-ticket-meta">
                        <span>
                            Customer: {{ $ticket->customer->name }}
                        </span>

                        <span>
                            Category: {{ ucfirst($ticket->category) }}
                        </span>

                        <span>
                            {{ $ticket->created_at->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <p class="support-ticket-count">
                        💬 {{ $ticket->messages_count }} messages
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

        @empty

            <div class="support-empty">
                <div class="support-empty-icon">📭</div>
                <h2>No Support Tickets Yet</h2>
                <p>There are currently no customer support requests.</p>
            </div>

        @endforelse

    </div>

</div>
@endsection