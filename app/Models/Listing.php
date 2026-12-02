<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Listing extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'price'           => 'integer',
        'rent_monthly'    => 'integer',
        'price_per_night' => 'integer',
        'deposit'         => 'integer',
        'charges_monthly' => 'integer',
        'beds'            => 'integer',
        'baths'           => 'integer',
        'area_m2'         => 'integer',
        'lot_m2'          => 'integer',
        'buildable'       => 'boolean',
        'pets_allowed'    => 'boolean',
        'furnished'       => 'boolean',
        'amenities'       => 'array',
        'listed_at'       => 'date',
    ];

    /* ================================================================
     |  ROUTING
     ================================================================ */

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /* ================================================================
     |  RELATIONS
     ================================================================ */

    public function images()
    {
        return $this->hasMany(ListingImage::class)->orderBy('position');
    }

    /* ================================================================
     |  SCOPES
     ================================================================ */

    public function scopeOnMarket($q)
    {
        return $q->whereIn('status', ['active', 'new', 'open_house', 'reduced']);
    }

    public function scopeForSale($q)
    {
        return $q->where('purpose', 'sale');
    }
    public function scopeForRent($q)
    {
        return $q->where('purpose', 'rent');
    }
    public function scopeLand($q)
    {
        return $q->where('type', 'land');
    }

    public function scopeAnnualRent($q)
    {
        return $q->where('purpose', 'rent')->where('rental_type', 'annual');
    }

    public function scopeSeasonalRent($q)
    {
        return $q->where('purpose', 'rent')->where('rental_type', 'seasonal');
    }

    /* ================================================================
     |  LABELS (display text — one place, always in sync)
     ================================================================ */

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'apartment'  => 'Appartement',
            'villa'      => 'Villa',
            'house'      => 'Maison',
            'duplex'     => 'Duplex',
            'land'       => 'Terrain',
            'commercial' => 'Local commercial',
            'building'   => 'Immeuble',
            default      => ucfirst($this->type),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new'        => 'Nouveau',
            'open_house' => 'Portes ouvertes',
            'reduced'    => 'Prix réduit',
            'pending'    => 'Sous compromis',
            'sold'       => 'Vendu',
            'rented'     => 'Loué',
            default      => 'Disponible',
        };
    }

    public function getStatusPillClassAttribute(): string
    {
        return match ($this->status) {
            'pending', 'reduced' => 'pill-warn',
            'sold', 'rented'     => 'pill-info',
            default              => 'pill-ok',
        };
    }

    public function getPurposeLabelAttribute(): string
    {
        return $this->purpose === 'rent' ? 'Location' : 'Vente';
    }

    /* ----------------------------------------------------------------
     |  Rental type — Annuelle / Saisonnière
     ---------------------------------------------------------------- */

    public function getRentalTypeLabelAttribute(): ?string
    {
        return match ($this->rental_type) {
            'annual'   => 'Annuelle',
            'seasonal' => 'Saisonnière',
            default    => null,
        };
    }

    public function getRentalTypePillClassAttribute(): string
    {
        return $this->rental_type === 'seasonal' ? 'pill-warn' : 'pill-info';
    }

    public function getIsSeasonalAttribute(): bool
    {
        return $this->purpose === 'rent' && $this->rental_type === 'seasonal';
    }

    public function getIsAnnualAttribute(): bool
    {
        return $this->purpose === 'rent' && $this->rental_type === 'annual';
    }

    /* ================================================================
     |  MONEY
     ================================================================ */

    public function getChargesLabelAttribute(): string
    {
        return $this->charges_monthly
            ? 'Charges ' . number_format($this->charges_monthly, 0, ',', ' ') . ' DT/mois'
            : 'Sans charges';
    }

    public function getDisplayPriceAttribute(): string
    {
        if ($this->purpose === 'rent') {
            if ($this->rental_type === 'seasonal' && $this->price_per_night) {
                return number_format($this->price_per_night, 0, ',', ' ') . ' DT/nuit';
            }
            if ($this->rent_monthly) {
                return number_format($this->rent_monthly, 0, ',', ' ') . ' DT/mois';
            }
        }

        if ($this->price) {
            return number_format($this->price, 0, ',', ' ') . ' DT';
        }

        return 'Prix sur demande';
    }

    /* ================================================================
     |  IMAGES
     |
     |  Priority order:
     |    1. Admin upload   → file on disk at storage/app/public/listings/...
     |    2. Seeder path    → file on disk at public/img/...
     |    3. SVG fallback   → deterministic colored block (never breaks,
     |                         no network request)
     ================================================================ */

    public function getImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->image, hero: true);
    }

    public function getGalleryImagesAttribute(): array
    {
        $images = $this->relationLoaded('images') ? $this->images : $this->images()->get();

        if ($images->isNotEmpty()) {
            return $images->map(fn($img) => [
                'src' => $this->resolveImageUrl($img->path),
                'alt' => $img->alt ?? $this->title,
            ])->all();
        }

        // No gallery rows — show the hero image alone
        return [['src' => $this->image_url, 'alt' => $this->image_alt ?: $this->title]];
    }

    /**
     * Resolve any stored image path to a browser-usable URL.
     *
     * @param  string|null  $path   Value from listings.image or listing_images.path
     * @param  bool         $hero   True when resolving the hero image (bigger SVG)
     */
    private function resolveImageUrl(?string $path, bool $hero = false): string
    {
        if (! $path) {
            return $this->svgPlaceholder($this->slug ?: (string) $this->id, $hero);
        }

        // 1. Admin upload — stored in storage/app/public/
        if (Str::startsWith($path, 'listings/')) {
            $onDisk = storage_path('app/public/' . $path);
            if (file_exists($onDisk)) {
                return asset('storage/' . $path);
            }
            // Path stored in DB but file missing — fall through
            return $this->svgPlaceholder($path, $hero);
        }

        // 2. Seeder / static path — stored in public/
        if (file_exists(public_path($path))) {
            return asset($path);
        }

        // 3. Nothing on disk — deterministic SVG fallback
        return $this->svgPlaceholder($path, $hero);
    }

    /**
     * A solid-color SVG seeded by the path. No network, no external
     * dependency, always renders. Same path → same color every time.
     */
    private function svgPlaceholder(string $seed, bool $hero = false): string
    {
        $w = $hero ? 720 : 1200;
        $h = $hero ? 540 : 800;
        $color = '#' . substr(md5($seed ?: 'keyhold'), 0, 6);

        $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 {$w} {$h}' preserveAspectRatio='xMidYMid slice'>"
            . "<rect width='{$w}' height='{$h}' fill='{$color}'/>"
            . "<g fill='rgba(255,255,255,0.35)'>"
            . "<path d='M{$w} " . ($h * 0.6) . " L" . ($w * 0.6) . " {$h} L{$w} {$h} Z'/>"
            . "</g>"
            . "<text x='50%' y='50%' font-family='sans-serif' font-size='" . ($hero ? 40 : 56) . "'"
            . " fill='rgba(255,255,255,0.7)' text-anchor='middle' dominant-baseline='middle'"
            . " letter-spacing='4'>KEYHOLD</text></svg>";

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
