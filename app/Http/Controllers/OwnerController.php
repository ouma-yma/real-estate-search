<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        return view('owners');
    }

    public function requestAssessment(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'email'   => ['required', 'email'],
            'address' => ['required', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:30'],
        ]);

        // TODO: dispatch a job / send notification to the agency

        return back()->with('status', 'Thanks — we\'ll send your rental analysis within 2 business days.');
    }
}