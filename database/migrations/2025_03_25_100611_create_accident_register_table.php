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
        Schema::create('accident_register', function (Blueprint $table) {
            $table->id('accident_id'); // Auto-incrementing primary key
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('company_entity_id');
            $table->unsignedBigInteger('branch_entity_id');
            $table->string('branch_code');
            $table->unsignedBigInteger('employee_id');
            $table->date('date_of_notice')->nullable();
            $table->time('time_of_notice')->nullable();
            $table->string('insurance_no')->nullable();
            $table->string('cause_of_injury')->nullable();
            $table->string('nature_of_injury')->nullable();
            $table->date('date_of_injury')->nullable();
            $table->time('time_of_injury')->nullable();
            $table->string('place_of_injury')->nullable();
            $table->string('activity_at_time_of_accident')->nullable();
            $table->string('person_giving_notice')->nullable();
            $table->string('person_entry_in_accident_book')->nullable();
            $table->string('witness_one')->nullable();
            $table->string('witness_two')->nullable();
            $table->string('remarks')->nullable();
            $table->integer('is_active')->default(1);
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accident_register');
    }
};
