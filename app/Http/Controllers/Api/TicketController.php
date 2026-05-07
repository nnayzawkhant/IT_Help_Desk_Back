<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected TicketRepositoryInterface $tickets;

    public function __construct(TicketRepositoryInterface $tickets)
    {
        $this->tickets = $tickets;
    }

    // CREATE
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'title' => 'required',
        ]);

        $data = $request->only(['category_id', 'subcategory_id', 'title', 'description']);

        $data['created_by'] = $request->user()->id; // ✅ EmployeeUser
        $data['ticket_no'] = 'IT-' . now()->format('Ym') . rand(1000, 9999);
        $data['status'] = 'pending';

        return response()->json($this->tickets->create($data));
    }

    // LIST
    public function index()
    {
        return response()->json($this->tickets->all());
    }

    // APPROVE
    public function approve(Request $request, Ticket $ticket)
    {
        if ($ticket->status !== 'pending') {
            return response()->json(['message' => 'Only pending'], 400);
        }

        $ticket->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now()
        ]);

        return response()->json($ticket);
    }

    // ASSIGN MANY USERS
    public function assign(Request $request, Ticket $ticket)
    {
        $request->validate([
            'user_ids' => 'required|array'
        ]);

        if ($ticket->status !== 'approved') {
            return response()->json(['message' => 'Must approve first'], 400);
        }

        foreach ($request->user_ids as $i => $id) {
            $ticket->assignedUsers()->attach($id, [
                'is_primary' => $i === 0,
                'assigned_at' => now()
            ]);
        }

        $ticket->update([
            'status' => 'assigned',
            'assigned_at' => now()
        ]);

        return response()->json($ticket);
    }

    // START
    public function start(Request $request, Ticket $ticket)
    {
        if ($ticket->status !== 'assigned') {
            return response()->json(['message' => 'Must assign'], 400);
        }

        $ticket->update([
            'status' => 'in_progress',
            'started_at' => now()
        ]);

        return response()->json($ticket);
    }

    // TESTING
    public function testing(Request $request, Ticket $ticket)
    {
        if ($ticket->status !== 'in_progress') {
            return response()->json(['message' => 'Must in progress'], 400);
        }

        $ticket->update([
            'status' => 'testing',
            'testing_at' => now()
        ]);

        return response()->json($ticket);
    }

    // BACK
    public function back(Ticket $ticket)
    {
        $ticket->update(['status' => 'in_progress']);
        return response()->json($ticket);
    }

    // RESOLVE
    public function resolve(Request $request, Ticket $ticket)
    {
        if ($ticket->status !== 'testing') {
            return response()->json(['message' => 'Must testing'], 400);
        }

        $ticket->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'final_approved_by' => $request->user()->id
        ]);

        return response()->json($ticket);
    }

    // ================= REJECT =================
    public function reject(Request $request, Ticket $ticket)
    {
        if ($ticket->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending tickets can be rejected'
            ], 400);
        }

        $ticket->update([
            'status' => 'rejected',
            'approved_by' => $request->user()->id,
            'approved_at' => now()
        ]);

        return response()->json([
            'message' => 'Ticket rejected successfully',
            'data' => $ticket
        ]);
    }
}
