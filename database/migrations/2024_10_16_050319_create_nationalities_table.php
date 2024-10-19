<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nationalities', function (Blueprint $table) {
            $table->bigIncrements('nationality_id'); // Primary key, auto-incrementing
            $table->string('country_code', 10); // Country code with max length of 10 characters
            $table->string('nationality_name', 100)->index(); // Nationality name with max length of 100 characters, indexed for sorting
            $table->timestamps(); // Created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nationalities');
    }
};
