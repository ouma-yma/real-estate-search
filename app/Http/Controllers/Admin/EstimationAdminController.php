<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EstimationRequest;
use Illuminate\Http\Request;

class EstimationAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = EstimationRequest::orderByDesc('created_at');

        if ($request->query('status')) {
            $query->where('status', $request->query('status'));
        }

        $estimations = $query->paginate(20)->withQueryString();

        return view('admin.estimations.index', compact('estimations'));
    }

    public function updateStatus(Request $request, EstimationRequest $estimation)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,visited,mandate_signed,lost',
            'agent_notes' => 'nullable|string|max:1000',
        ]);

        $estimation->update([
            'status' => $request->status,
            'agent_notes' => $request->agent_notes,
        ]);

        return back()->with('status', 'Statut mis à jour.');
    }
}