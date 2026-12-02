<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estimation_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('phone', 30); // Required in Tunisia
            $table->string('email', 150)->nullable(); // Optional
            $table->string('address');
            $table->string('neighborhood', 100)->nullable();
            
            // Property Details
            $table->enum('property_type', ['apartment', 'villa', 'house', 'duplex', 'land', 'commercial']);
            $table->unsignedInteger('area_m2');
            $table->unsignedTinyInteger('beds')->nullable();
            $table->enum('condition', ['recent', 'good', 'to_renovate'])->default('good');
            
            // Timing (Crucial for sales logic)
            $table->enum('timeline', ['urgent', '3_6_months', 'not_pressed'])->default('not_pressed');
            
            // Workflow Tracking
            $table->enum('status', ['new', 'contacted', 'visited', 'mandate_signed', 'lost'])->default('new');
            $table->text('agent_notes')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimation_requests');
    }
};