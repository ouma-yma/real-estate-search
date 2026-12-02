<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListingRequest;
use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::query()->orderByDesc('created_at');

        if ($q = $request->query('q')) {
            $query->where(fn ($w) => $w
                ->where('title', 'like', "%{$q}%")
                ->orWhere('neighborhood', 'like', "%{$q}%")
                ->orWhere('address', 'like', "%{$q}%"));
        }
        if ($p = $request->query('purpose')) {
            $query->where('purpose', $p);
        }
        if ($t = $request->query('type')) {
            $query->where('type', $t);
        }
        if ($rt = $request->query('rental_type')) {
            $query->where('rental_type', $rt);
        }

        $listings = $query->paginate(20)->withQueryString();

        return view('admin.listings.index', compact('listings'));
    }

    public function create()
    {
        return view('admin.listings.create', ['listing' => new Listing()]);
    }

    public function store(StoreListingRequest $request)
    {
        $data = $this->prepare($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $listing = Listing::create($data);

        // Handle Gallery Uploads
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $i => $file) {
                $path = $file->store('listings/gallery', 'public');
                $listing->images()->create([
                    'path'     => $path,
                    'alt'      => $listing->title,
                    'position' => $i + 1,
                ]);
            }
        }

        return redirect()->route('admin.listings.index')
            ->with('status', 'Bien créé avec succès.');
    }

    public function edit(Listing $listing)
    {
        $listing->load('images');
        return view('admin.listings.edit', compact('listing'));
    }

    public function update(StoreListingRequest $request, Listing $listing)
    {
        $data = $this->prepare($request);

        if ($data['title'] !== $listing->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $listing->id);
        }

        $listing->update($data);

        // Append new gallery images if any
        if ($request->hasFile('gallery_images')) {
            $start = $listing->images()->max('position') ?? 0;
            foreach ($request->file('gallery_images') as $i => $file) {
                $path = $file->store('listings/gallery', 'public');
                $listing->images()->create([
                    'path'     => $path,
                    'alt'      => $listing->title,
                    'position' => $start + $i + 1,
                ]);
            }
        }

        return redirect()->route('admin.listings.index')
            ->with('status', 'Bien mis à jour.');
    }

    public function destroy(Listing $listing)
    {
        // Clean up uploaded files
        if (Str::startsWith($listing->image, 'listings/')) {
            Storage::disk('public')->delete($listing->image);
        }
        foreach ($listing->images as $img) {
            if (Str::startsWith($img->path, 'listings/')) {
                Storage::disk('public')->delete($img->path);
            }
        }

        $listing->delete();

        return redirect()->route('admin.listings.index')
            ->with('status', 'Bien supprimé.');
    }

    public function destroyImage(Listing $listing, ListingImage $image)
    {
        abort_unless($image->listing_id === $listing->id, 404);

        if (Str::startsWith($image->path, 'listings/')) {
            Storage::disk('public')->delete($image->path);
        }
        $image->delete();

        return back()->with('status', 'Image supprimée.');
    }

    /* ------------------------------------------------------------------ */

    private function prepare(StoreListingRequest $request): array
    {
        $data = $request->validated();
        unset($data['image_file'], $data['gallery_images']);

        // 1. Handle Hero Image Upload
        if ($request->hasFile('image_file')) {
            $data['image'] = $request->file('image_file')->store('listings/heroes', 'public');
        }

        // 2. Handle Purpose & Pricing Logic
        if ($data['purpose'] === 'rent') {
            // Sale price is irrelevant for a rental
            $data['price'] = null;

            if (($data['rental_type'] ?? null) === 'annual') {
                // Annual → no per-night price, no seasonal period
                $data['price_per_night'] = null;
                $data['seasonal_period'] = null;
            } elseif (($data['rental_type'] ?? null) === 'seasonal') {
                // Seasonal → no monthly rent, no lease term, deposit usually not applicable
                $data['rent_monthly'] = null;
                $data['lease_term']   = null;
            }
        } else {
            // Sale — clear every rental field
            $data['rental_type']     = null;
            $data['rent_monthly']    = null;
            $data['price_per_night'] = null;
            $data['seasonal_period'] = null;
            $data['deposit']         = null;
            $data['lease_term']      = null;
        }

        // 3. Handle Land Specifics
        if ($data['type'] === 'land') {
            $data['beds']    = null;
            $data['baths']   = null;
            $data['area_m2'] = null;
            $data['etage']   = null;
        }

        // 4. Handle Amenities (Merge Checkboxes + Custom Text)
        $amenities = $data['amenities'] ?? [];
        
        if ($request->filled('custom_amenities')) {
            // Split by comma, trim whitespace, and merge with checkbox selections
            $custom = array_map('trim', explode(',', $request->input('custom_amenities')));
            $amenities = array_merge($amenities, $custom);
        }
        
        // Remove empty values and duplicates, then reset array keys
        $data['amenities'] = array_values(array_filter(array_unique($amenities)));

        // 5. Handle Booleans
        $data['furnished']    = $request->boolean('furnished');
        $data['pets_allowed'] = $request->boolean('pets_allowed');
        $data['buildable']    = $request->boolean('buildable');

        return $data;
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'bien';
        $slug = $base;
        $i = 1;

        while (Listing::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
    }
}