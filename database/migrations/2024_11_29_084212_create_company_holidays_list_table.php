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
        Schema::create('company_holidays_list', function (Blueprint $table) {
            $table->id('company_holidays_id'); // Primary key
            $table->integer('company_id'); // No foreign key constraint
            $table->integer('entity_id'); // No foreign key constraint
            $table->integer('branch_id'); // No foreign key constraint
            $table->bigInteger('holiday_id');// No foreign key constraint
            $table->integer('is_active')->default(1);
            $table->timestamps(); // Common timestamps (created_at and updated_at)

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_holidays_list');
    }
};
