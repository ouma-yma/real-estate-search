<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFulltextToListings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    // Only works on MySQL/MariaDB
    DB::statement('ALTER TABLE listings ADD FULLTEXT search_idx (title, description, address)');
}

public function down(): void
{
    DB::statement('ALTER TABLE listings DROP INDEX search_idx');
}
}
