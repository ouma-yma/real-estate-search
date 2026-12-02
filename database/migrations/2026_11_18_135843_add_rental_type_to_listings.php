<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->enum('rental_type', ['annual', 'seasonal'])->nullable()->after('lease_term');
            $table->unsignedInteger('price_per_night')->nullable()->after('rent_monthly');
            $table->string('seasonal_period', 100)->nullable()->after('rental_type');
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['rental_type', 'price_per_night', 'seasonal_period']);
        });
    }
};