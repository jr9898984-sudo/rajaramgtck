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
        Schema::create('address_details', function (Blueprint $table) {
            $table->increments('address_id'); // Auto-incrementing primary key

            // Current Address Fields
            $table->string('current_address_line1')->nullable(); // Current Address Line 1
            $table->string('current_city')->nullable(); // Current City
            $table->string('current_state')->nullable(); // Current State
            $table->string('current_zip_code')->nullable(); // Current Zip Code
            $table->string('current_country')->nullable(); // Current Country
            
            // Permanent Address Fields
            $table->string('permanent_address_line1')->nullable(); // Permanent Address Line 1
            $table->string('permanent_city')->nullable(); // Permanent City
            $table->string('permanent_state')->nullable(); // Permanent State
            $table->string('permanent_zip_code')->nullable(); // Permanent Zip Code
            $table->string('permanent_country')->nullable(); // Permanent Country

            $table->timestamps(); // Automatically managed created_at and updated_at columns
        });
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('address_details');
    }
};
