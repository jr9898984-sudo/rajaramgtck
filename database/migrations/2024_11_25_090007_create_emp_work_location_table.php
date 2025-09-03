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
        Schema::create('emp_work_location', function (Blueprint $table) {
            $table->id('emp_location_id'); // Primary Key: emp_location_id
            $table->unsignedBigInteger('employee_personal_idid'); // Emp company job ID
          // Foreign Key referencing the employee_personal_details table
          $table->unsignedBigInteger('employee_personal_id');
            $table->string('work_location')->nullable(); // Work location
            $table->string('working_location_code')->nullable(); // Working location code
            $table->string('working_location_name')->nullable(); // Working location name
            $table->string('working_state')->nullable(); // Working state
            $table->string('working_city')->nullable(); // Working city
            $table->string('working_zone')->nullable(); // Working zone

            // Statutory location columns
            $table->string('statutory_location')->nullable(); // Statutory work location
            $table->string('statutory_location_code')->nullable(); // Statutory working location code
            $table->string('statutory_location_name')->nullable(); // Statutory working location name
            $table->string('statutory_state')->nullable(); // Statutory working state
            $table->string('statutory_city')->nullable(); // Statutory working city
            $table->string('statutory_zone')->nullable(); // Statutory working zone

            // Foreign key constraint for emp_company_job_id
            $table->foreign('employee_personal_id')
                  ->references('employee_personal_id') // Assuming `emp_company_job_id` is the primary key of the related company jobs table
                  ->on('emp_company_table') // Ensure this is the correct table name for the company job table
                  ->onDelete('cascade'); // Cascade delete when related company job record is deleted

                  $table->foreign('employee_personal_id')
                  ->references('emp_per_id')
                  ->on('employee_personal_details')
                  ->onDelete('cascade'); // Cascade delete when employee personal details are deleted
  
            // Add timestamps
            $table->timestamps(); // Created at and updated at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_work_location');
    }
};
