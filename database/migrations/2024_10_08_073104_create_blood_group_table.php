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
        Schema::create('blood_group', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('blood_group_name'); // Column for the blood group name
            $table->integer('is_active')->default(1); // Column to indicate if the blood group is active (0 = inactive, 1 = active)
            $table->timestamps(); // Created and updated timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_group'); // Drop the blood_group table if rolling back
    }
};
