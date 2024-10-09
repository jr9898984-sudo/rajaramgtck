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
        Schema::create('identity_information', function (Blueprint $table) {
            $table->increments('idef_id'); // Auto-incrementing primary key, no nullable
            $table->string('aadhaar_card_number')->unique()->nullable(); // Aadhaar card number field
            $table->string('pan_card_number')->unique()->nullable(); // PAN card number field
            $table->timestamps(); // Automatically managed created_at and updated_at columns
        });
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('identity_information');
    }
};
