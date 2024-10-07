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




            $table->increments('job_id'); // Auto-incrementing primary key


            // Job Details Fields
            $table->string('company_entity_name')->nullable(); // Entity / Company Name
            $table->string('business_unit')->nullable(); // Business Unit
            $table->string('department')->nullable(); // Department
            $table->string('sub_department')->nullable(); // Sub Department
            $table->string('function')->nullable(); // Function
            $table->string('sub_function')->nullable(); // Sub Function
            $table->string('zone')->nullable(); // Zone
            $table->string('grade')->nullable(); // Grade
            $table->string('brand')->nullable(); // Brand
            $table->string('designation')->nullable(); // Designation
            $table->string('reporting_manager_name')->nullable(); // Reporting Manager Name
            $table->string('work_location')->nullable(); // Work Location
            $table->string('statutory_state')->nullable(); // Statutory State
            $table->string('statutory_city')->nullable(); // Statutory City
            $table->string('statutory_location_code')->nullable(); // Statutory Location Code
            $table->string('statutory_location_name')->nullable(); // Statutory Location Name

            // Employment Type Enum
            $table->enum('employment_type', ['fulltime', 'FTC', 'offroll', 'consultant'])->nullable();

            $table->integer('employee_status')->default(1); // Employee Status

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
