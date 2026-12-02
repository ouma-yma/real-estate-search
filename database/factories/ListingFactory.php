<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ListingFactory extends Factory
{
    public function definition(): array
    {
        // Tunisian locations
        $neighborhoods = [
            ['Hammamet',    'Hammamet', 'Nabeul'],
            ['Mrezga',      'Hammamet', 'Nabeul'],
            ['Nabeul',      'Nabeul',   'Nabeul'],
            ['Yasmine Hammamet', 'Hammamet', 'Nabeul'],
            ['Korba',       'Korba',    'Nabeul'],
            ['Bou Argoub',  'Bou Argoub','Nabeul'],
            ['La Marsa',    'La Marsa', 'Tunis'],
            ['Gammarth',    'La Marsa', 'Tunis'],
            ['Carthage',    'Carthage', 'Tunis'],
            ['Menzah 6',    'El Menzah','Tunis'],
            ['La Soukra',   'La Soukra','Ariana'],
            ['Lac 2',       'Les Berges du Lac', 'Tunis'],
        ];

        // Tunisian property types (weighted — apartments most common)
        $types = [
            'apartment', 'apartment', 'apartment', 'apartment',
            'villa', 'villa', 'house', 'duplex', 'land', 'commercial',
        ];

        $statuses = ['active', 'active', 'active', 'new', 'open_house', 'reduced', 'pending'];

        $hood       = $this->faker->randomElement($neighborhoods);
        $type       = $this->faker->randomElement($types);
        $purpose    = $this->faker->randomElement(['sale', 'sale', 'rent', 'rent']);
        $status     = $this->faker->randomElement($statuses);

        $beds  = $type === 'land' ? null : $this->faker->numberBetween(1, 5);
        $baths = $type === 'land' ? null : $this->faker->numberBetween(1, 3);

        $area_m2 = match ($type) {
            'apartment'  => $this->faker->numberBetween(45, 180),
            'villa'      => $this->faker->numberBetween(150, 450),
            'house'      => $this->faker->numberBetween(100, 280),
            'duplex'     => $this->faker->numberBetween(120, 320),
            'land'       => null,
            'commercial' => $this->faker->numberBetween(40, 400),
            default      => $this->faker->numberBetween(80, 250),
        };

        // Sale prices in DT
        $price = match ($type) {
            'apartment'  => $this->faker->numberBetween(150, 800) * 1_000,
            'villa'      => $this->faker->numberBetween(400, 2_000) * 1_000,
            'house'      => $this->faker->numberBetween(250, 900) * 1_000,
            'duplex'     => $this->faker->numberBetween(300, 700) * 1_000,
            'land'       => $this->faker->numberBetween(80, 600) * 1_000,
            'commercial' => $this->faker->numberBetween(200, 900) * 1_000,
            default      => $this->faker->numberBetween(150, 600) * 1_000,
        };

        // Rental pricing — annual (DT/mois) or seasonal (DT/nuit)
        $rental_type     = null;
        $rent_monthly    = null;
        $price_per_night = null;
        $seasonal_period = null;
        $lease_term      = null;
        $deposit         = null;

        if ($purpose === 'rent') {
            $rental_type = $this->faker->randomElement(['annual', 'annual', 'seasonal']);

            if ($rental_type === 'annual') {
                $rent_monthly = match ($type) {
                    'apartment'  => $this->faker->numberBetween(500, 2_500),
                    'villa'      => $this->faker->numberBetween(1_500, 6_000),
                    'house'      => $this->faker->numberBetween(800, 3_000),
                    'duplex'     => $this->faker->numberBetween(1_000, 3_500),
                    'land'       => $this->faker->numberBetween(300, 1_500),
                    'commercial' => $this->faker->numberBetween(800, 4_000),
                    default      => $this->faker->numberBetween(600, 2_500),
                };
                $lease_term = $this->faker->randomElement(['12 mois', '6 mois', 'sans engagement']);
                $deposit    = $rent_monthly * 2;
            } else {
                $price_per_night = match ($type) {
                    'apartment'  => $this->faker->numberBetween(80, 300),
                    'villa'      => $this->faker->numberBetween(250, 800),
                    'house'      => $this->faker->numberBetween(150, 400),
                    'duplex'     => $this->faker->numberBetween(180, 450),
                    default      => $this->faker->numberBetween(80, 300),
                };
                $seasonal_period = $this->faker->randomElement([
                    'Juin – Septembre',
                    'Juillet – Août',
                    'Avril – Octobre',
                    'Haute saison uniquement',
                ]);
            }
        }

        // Street address
        $streetNo   = $this->faker->numberBetween(1, 250);
        $streetName = $this->faker->randomElement([
            'Avenue des États-Unis', 'Avenue Habib Bourguiba',
            'Rue du Lac Léman', 'Route de Mrezga',
            'Avenue de la République', 'Rue Ibn Khaldoun',
            'Route Touristique', 'Rue de la Plage',
        ]);

        $typeLabel = match ($type) {
            'apartment'  => 'Appartement',
            'villa'      => 'Villa',
            'house'      => 'Maison',
            'duplex'     => 'Duplex',
            'land'       => 'Terrain',
            'commercial' => 'Local commercial',
            'building'   => 'Immeuble',
            default      => ucfirst($type),
        };

        $title = match ($type) {
            'land'       => "Terrain {$hood[0]} — " . $this->faker->numberBetween(200, 2_000) . " m²",
            'commercial' => "Local commercial {$hood[0]} — {$area_m2} m²",
            default      => "{$typeLabel} {$hood[0]} — {$area_m2} m²",
        };

        $imageIndex = $this->faker->numberBetween(1, 6);

        return [
            'slug'            => Str::slug($title) . '-' . Str::lower(Str::random(6)),
            'title'           => $title,
            'address'         => "{$streetNo}, {$streetName}",
            'neighborhood'    => $hood[0],
            'delegation'      => $hood[1],
            'gouvernorat'     => $hood[2],

            'purpose'         => $purpose,
            'type'            => $type,
            'status'          => $status,

            'price'           => $purpose === 'sale' ? $price : null,
            'rent_monthly'    => $rent_monthly,
            'price_per_night' => $price_per_night,
            'rental_type'     => $rental_type,
            'seasonal_period' => $seasonal_period,
            'deposit'         => $deposit,
            'charges_monthly' => $this->faker->boolean(60) ? $this->faker->numberBetween(40, 250) : null,
            'lease_term'      => $lease_term,

            'beds'            => $beds,
            'baths'           => $baths,
            'area_m2'         => $area_m2,
            'etage'           => $type === 'land' ? null : $this->faker->randomElement(['RDC', '1er étage', '2ème étage', '3ème étage', 'Villa individuelle']),
            'lot_m2'          => $type === 'land' ? $this->faker->numberBetween(200, 2_000) : ($type === 'villa' ? $this->faker->numberBetween(300, 800) : null),
            'zoning'          => $type === 'land' ? $this->faker->randomElement(['Constructible', 'Agricole', 'Mixte']) : null,
            'buildable'       => $type === 'land' ? $this->faker->boolean(70) : null,
            'titre_foncier'   => $this->faker->boolean(40) ? 'TF ' . $this->faker->numberBetween(1000, 99999) . '/20' . $this->faker->numberBetween(10, 23) : null,

            'feature'         => $this->faker->randomElement([
                'Vue mer', 'Terrasse', 'Jardin', 'Piscine', 'Garage',
                'Climatisation', 'Cuisine équipée', 'Ascenseur',
                'Proche plage', 'Quartier calme', 'Meublé', 'Neuf',
            ]),
            'description'     => $this->faker->paragraph(3),
            'pets_allowed'    => $this->faker->boolean(30),
            'furnished'       => $this->faker->boolean(20),

            'image'           => "img/r-{$imageIndex}.jpg",
            'image_alt'       => "{$title} — {$hood[0]}",
            'listed_at'       => $this->faker->dateTimeBetween('-90 days', 'now'),
        ];
    }
}