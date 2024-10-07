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
        Schema::create('job_detail', function (Blueprint $table) {
            $table->increments('job_id'); // Auto-incrementing primary key, no nullable
            $table->string('company_entity_name')->nullable();
            $table->string('business_unit')->nullable();
            $table->string('department')->nullable();
            $table->string('sub_department')->nullable();
            $table->string('function')->nullable();
            $table->string('sub_function')->nullable();
            $table->string('zone')->nullable(); // Changed 'Zone' to lowercase to follow convention
            $table->string('grade')->nullable();
            $table->string('brand')->nullable();
            $table->string('designation')->nullable();
            $table->string('reporting_manager_name')->nullable(); // Corrected 'repoting_manger_name'
            $table->string('work_location')->nullable();
            $table->string('statutory_state')->nullable();
            $table->string('statutory_city')->nullable();
            $table->string('statutorylocation_code')->nullable();
            $table->string('statutorylocation_name')->nullable();
            $table->string('employment_status')->nullable();


            // Employment Type Enum
            $table->enum('employment_type', ['fulltime', 'FTC', 'offroll', 'consultant'])->nullable();

            $table->string('employee_status')->nullable(); // Employee Status

            $table->timestamps(); // Automatically managed created_at and updated_at columns
        });
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_detail');
    }
};
