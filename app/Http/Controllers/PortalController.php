<?php

namespace App\Http\Controllers;

use App\Models\{Payment, Ticket, Document, Notice};
use Illuminate\Support\Facades\Auth;

class PortalController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (! $tenant) {
            return redirect()->route('home')
                ->with('error', 'Your account is not linked to a tenancy yet.');
        }

        $lease    = $tenant->activeLease;
        $property = $lease?->property;

        return view('portal.index', [
            'tenant'        => $tenant,
            'lease'         => $lease,
            'property'      => $property,
            'balance'       => $tenant->currentBalance(),
            'payments'      => Payment::where('tenant_id', $tenant->id)->latest('paid_at')->limit(4)->get(),
            'tickets'       => Ticket::where('tenant_id', $tenant->id)->latest()->limit(3)->get(),
            'documents'     => Document::where('lease_id', $lease?->id)->get(),
            'notices'       => $property
                ? Notice::where('building_id', $property->building_id)->latest('published_at')->limit(3)->get()
                : collect(),
            'unreadNotices' => $tenant->unreadNotices()->count(),
        ]);
    }
}