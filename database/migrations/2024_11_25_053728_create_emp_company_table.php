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
        Schema::create('emp_company_table', function (Blueprint $table) {
            $table->id('job_id'); // Primary key for the table
            $table->string('employee_id'); // Employee ID
            $table->unsignedBigInteger('employee_personal_id'); // Foreign key column for employee personal details
            $table->unsignedBigInteger('company_id')->nullable(); // Company ID
            $table->unsignedBigInteger('company_entity_id')->nullable(); // Company Entity ID
            $table->unsignedBigInteger('company_branch_id')->nullable(); // Company Branch ID
            $table->integer('is_active')->default(1); // Indicates if the record is active

            // Define foreign key constraints
            $table->foreign('employee_personal_id')
                ->references('emp_per_id')
                ->on('employee_personal_details')
                ->onDelete('cascade');

         
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_company_table');
    }
};
