<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()  { return view('rentals.index', ['properties' => collect()]); }
public function show(Property $property) { return view('rentals.show', compact('property')); }
public function apply(Request $request, Property $property) { return back()->with('status', 'Application received.'); }

}