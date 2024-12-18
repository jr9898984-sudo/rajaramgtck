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
        Schema::create('content_register', function (Blueprint $table) {
            $table->id('id'); // Primary key
            $table->string('page_name'); 
            $table->json('header_details');
            $table->integer('is_active')->default(1);
            $table->timestamps();

           
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_register');
    }
};
