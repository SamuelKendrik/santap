<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportController extends Controller
{
    // CUSTOMER: List customer's support tickets
    public function index(Request $request)
    {
        $tickets = $request->user()
            ->supportTickets()
            ->with('messages')
            ->latest()
            ->get();

        return view('support.index', compact('tickets'));
    }

    // CUSTOMER: Form to create a ticket
    public function create()
    {
        return view('support.create');
    }

    // CUSTOMER: Store a new ticket
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:150',
            'category' => 'required|in:account,subscription,payment,food,other',
            'message' => 'required|string|max:5000',
        ]);

        $ticket = DB::transaction(function () use ($request, $validated) {
            $ticket = $request->user()->supportTickets()->create([
                'subject' => $validated['subject'],
                'category' => $validated['category'],
                'status' => 'open',
            ]);

            $ticket->messages()->create([
                'user_id' => $request->user()->id,
                'message' => $validated['message'],
            ]);

            return $ticket;
        });

        return redirect()
            ->route('support.show', $ticket)
            ->with('success', 'Your support request has been successfully submitted.');
    }

    // CUSTOMER: View conversation
    public function show(Request $request, SupportTicket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        $ticket->load('messages.sender');

        return view('support.show', compact('ticket'));
    }

    // CUSTOMER: Reply to conversation
    public function reply(Request $request, SupportTicket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        if ($ticket->status === 'resolved') {
            return back()->with('error', 'This support ticket has already been resolved.');
        }

        $validated = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $ticket->messages()->create([
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Your message has been successfully sent.');
    }

    // ADMIN: List all support tickets
    public function adminIndex()
    {
        $tickets = SupportTicket::with('customer')
            ->withCount('messages')
            ->latest()
            ->get();

        return view('admin.support.index', compact('tickets'));
    }

    // ADMIN: View conversation
    public function adminShow(SupportTicket $ticket)
    {
        $ticket->load('customer', 'messages.sender');

        return view('admin.support.show', compact('ticket'));
    }

    // ADMIN: Reply to customer
    public function adminReply(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        DB::transaction(function () use ($request, $ticket, $validated) {
            $ticket->messages()->create([
                'user_id' => $request->user()->id,
                'message' => $validated['message'],
            ]);

            if ($ticket->status === 'open') {
                $ticket->update([
                    'status' => 'in_progress',
                    'assigned_admin_id' => $request->user()->id,
                ]);
            }
        });

        return back()->with('success', 'Your reply has been successfully sent.');
    }

    // ADMIN: Update ticket status
    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved',
        ]);

        $ticket->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'The support ticket status has been successfully updated.');
    }
}