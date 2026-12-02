<?php

namespace App\Http\Controllers;

use App\Models\Listing;

class HomeController extends Controller
{
    public function index()
    {
        // Top 6 most recent listings on the market
        $featuredListings = Listing::onMarket()
            ->orderByDesc('listed_at')
            ->limit(6)
            ->get();

        // Counts for the search dropdowns
        $counts = [
            'sale'     => Listing::onMarket()->forSale()->count(),
            'rent'     => Listing::onMarket()->forRent()->count(),
            'seasonal' => Listing::onMarket()->seasonalRent()->count(),
        ];

        return view('home', compact('featuredListings', 'counts'));
    }
}