<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::onMarket();

        // --- Purpose
        $purpose = $request->query('purpose');
        if (in_array($purpose, ['sale', 'rent'], true)) {
            $query->where('purpose', $purpose);
        }

        // --- Rental type — only meaningful when purpose = rent
        $rentalType = $request->query('rental_type');
        if ($purpose === 'rent' && in_array($rentalType, ['annual', 'seasonal'], true)) {
            $query->where('rental_type', $rentalType);
        }

        // --- Property type
        if ($t = $request->query('type')) {
            $query->where('type', $t);
        }

        // --- Bedrooms
        $beds = $request->query('beds');
        if ($beds === 'studio') {
            $query->where('beds', 0);
        } elseif ($beds !== null && $beds !== '') {
            $query->where('beds', '>=', (int) $beds);
        }

        // --- Price range (column depends on purpose)
        $min = $request->query('min');
        $max = $request->query('max');

        if ($purpose === 'rent') {
            if ($rentalType === 'seasonal') {
                // seasonal → filter by price_per_night
                if ($min !== null && $min !== '') $query->where('price_per_night', '>=', (int) $min);
                if ($max !== null && $max !== '') $query->where('price_per_night', '<=', (int) $max);
            } else {
                // annual → filter by rent_monthly
                if ($min !== null && $min !== '') $query->where('rent_monthly', '>=', (int) $min);
                if ($max !== null && $max !== '') $query->where('rent_monthly', '<=', (int) $max);
            }
        } elseif ($purpose === 'sale') {
            if ($min !== null && $min !== '') $query->where('price', '>=', (int) $min);
            if ($max !== null && $max !== '') $query->where('price', '<=', (int) $max);
        } else {
            if ($min !== null && $min !== '') $query->whereRaw('COALESCE(price, rent_monthly) >= ?', [(int) $min]);
            if ($max !== null && $max !== '') $query->whereRaw('COALESCE(price, rent_monthly) <= ?', [(int) $max]);
        }

        // --- Neighborhood
        $hoods = array_filter((array) $request->query('hood', []));
        if (! empty($hoods)) {
            $query->whereIn('neighborhood', $hoods);
        }

        // --- Sort
        $query = match ($request->query('sort')) {
            'price-asc'  => $query->orderByRaw('COALESCE(price, rent_monthly, price_per_night) ASC'),
            'price-desc' => $query->orderByRaw('COALESCE(price, rent_monthly, price_per_night) DESC'),
            'size'       => $query->orderByRaw('COALESCE(area_m2, lot_m2) DESC'),
            default      => $query->orderByDesc('listed_at'),
        };

        $listings = $query->paginate(12)->withQueryString();

        $stats = [
            'active'       => Listing::onMarket()->count(),
            'median_dom'   => 21,
            'sale_to_list' => 98.4,
            'open_houses'  => Listing::where('status', 'open_house')->count(),
        ];

        $neighborhoods = Listing::query()
            ->select('neighborhood')
            ->whereNotNull('neighborhood')
            ->where('neighborhood', '!=', '')
            ->distinct()
            ->orderBy('neighborhood')
            ->pluck('neighborhood');

        return view('properties.index', compact('listings', 'stats', 'neighborhoods'));
    }

    public function show(Listing $listing)
    {
        $listing->load('images');
        return view('properties.show', compact('listing'));
    }
}