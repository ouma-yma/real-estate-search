<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'       => Listing::count(),
            'sale'        => Listing::where('purpose', 'sale')->count(),
            'rent'        => Listing::where('purpose', 'rent')->count(),
            'land'        => Listing::where('type', 'land')->count(),
            'new_week'    => Listing::where('created_at', '>=', now()->subDays(7))->count(),
            'sold'        => Listing::whereIn('status', ['sold', 'rented'])->count(),
        ];

        $recent = Listing::orderByDesc('created_at')->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}