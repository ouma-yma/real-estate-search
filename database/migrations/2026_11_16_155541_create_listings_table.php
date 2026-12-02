<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('address')->nullable();

            // Location — Tunisian administrative units
            $table->string('neighborhood');                    // "La Marsa", "Menzah 6"
            $table->string('delegation')->nullable();          // "La Marsa", "Ariana"
            $table->string('gouvernorat')->nullable();         // "Tunis", "Ariana", "Nabeul"

            // What it is
            $table->enum('purpose', ['sale', 'rent'])->default('sale');
            $table->enum('type', [
                'apartment', 'villa', 'house', 'duplex',
                'land', 'commercial', 'building',
            ]);
            $table->enum('status', [
                'active', 'new', 'open_house', 'reduced',
                'pending', 'sold', 'rented',
            ])->default('active');

            // Money — TND
            $table->unsignedBigInteger('price')->nullable();
            $table->unsignedInteger('rent_monthly')->nullable();
            $table->unsignedInteger('deposit')->nullable();
            $table->unsignedInteger('charges_monthly')->nullable();
            $table->string('lease_term')->nullable();

            // Residential (nullable for land)
            $table->unsignedTinyInteger('beds')->nullable();
            $table->unsignedTinyInteger('baths')->nullable();
            $table->unsignedInteger('area_m2')->nullable();
            $table->string('etage')->nullable();

            // Land
            $table->unsignedInteger('lot_m2')->nullable();
            $table->string('zoning')->nullable();
            $table->boolean('buildable')->nullable();
            $table->string('titre_foncier')->nullable();

            // Extras
            $table->string('feature')->nullable();
            $table->string('description', 1000)->nullable();
            $table->boolean('pets_allowed')->nullable();
            $table->boolean('furnished')->default(false);

            // Media
            $table->string('image');
            $table->string('image_alt');

            $table->date('listed_at');
            $table->timestamps();

            $table->index(['purpose', 'status', 'listed_at']);
            $table->index('price');
            $table->index('rent_monthly');
            $table->index('neighborhood');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};