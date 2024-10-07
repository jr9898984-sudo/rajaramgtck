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
        Schema::create('address_detail', function (Blueprint $table) {
            $table->increments('address_id'); // Auto-incrementing primary key, no nullable
            $table->string('present_address')->nullable();
            $table->string('present_address_postal_code')->nullable();
            $table->string('present_address_state')->nullable();
            $table->string('present_address_country')->nullable();
            
            $table->string('permanent_address')->nullable();
            $table->string('permanent_address_postal_code')->nullable();
            $table->string('permanent_address_state')->nullable();
            $table->string('permanent_address_country')->nullable();

            $table->timestamps(); // Automatically managed created_at and updated_at columns
        });
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('address_detail');
    }
};
