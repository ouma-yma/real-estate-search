<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'priority'    => ['required', 'in:routine,urgent,emergency'],
        ]);

        $ticket = Auth::user()->tenant->tickets()->create($data + [
            'status' => 'submitted',
        ]);

        return back()->with('status', "Request #{$ticket->id} submitted.");
    }
}