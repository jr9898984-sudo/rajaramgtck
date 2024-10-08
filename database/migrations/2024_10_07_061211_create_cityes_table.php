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
        Schema::create('cityes', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key 'id'
            $table->foreignId('state_id')->constrained('states')->onDelete('cascade'); // Foreign key referencing states
            $table->string('city_name'); // Name of the city
            $table->integer('is_active')->default(1); // New column to indicate if the zone is active (0 = inactive, 1 = active)
            $table->timestamps(); // Created and updated timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cityes');
    }
};
