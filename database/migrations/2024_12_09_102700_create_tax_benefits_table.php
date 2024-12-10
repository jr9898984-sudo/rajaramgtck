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
        Schema::create('tax_benefits', function (Blueprint $table) {
            $table->id('tax_id'); // Primary key
            $table->string('company_id'); //  foreign key constraint
            $table->string('tax_name')->nullable(); 
            $table->date('rate')->nullable();
            $table->integer('is_active')->default(1);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tax_benefits');
    }
};
