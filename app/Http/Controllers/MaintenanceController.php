<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function create()
    {
        return view('maintenance.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category'    => ['required', 'in:appliance,plumbing,electrical,hvac,other'],
            'description' => ['required', 'string', 'max:2000'],
            'priority'    => ['required', 'in:routine,urgent,emergency'],
        ]);

        // TODO: create a Ticket record, notify the manager

        return back()->with('status', 'Request received. We\'ll be in touch within one business day.');
    }
}