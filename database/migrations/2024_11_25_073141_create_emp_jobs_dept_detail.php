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
        Schema::create('emp_jobs_dept_detail', function (Blueprint $table) {
            // Primary Key
            $table->id('emp_jobs_dept_id'); 
            
            // Foreign Key referencing the emp_company_table
            $table->unsignedBigInteger('employee_personal_idid');
            
            // Foreign Key referencing the employee_personal_details table
            $table->unsignedBigInteger('employee_personal_id');
            
            // Other columns (nullable where appropriate)
            $table->string('department')->nullable();
            $table->string('grade')->nullable();
            $table->string('band')->nullable();
            $table->string('designation')->nullable();
            $table->string('business_unit')->nullable();
            $table->string('reporting_manager_name')->nullable();
            $table->string('employment_type')->nullable();
            $table->date('entity_date_of_joining')->nullable();
            $table->date('group_date_of_joining')->nullable();
            $table->date('position_start_date')->nullable();
            $table->date('position_end_date')->nullable(); // nullable end date

            // is_active column, default to 1
            $table->integer('is_active')->default(1); // Indicates if the record is active

            // Foreign key constraint for employee_personal_id
            $table->foreign('employee_personal_id')
                ->references('employee_personal_id')
                ->on('emp_company_table')
                ->onDelete('cascade'); // Cascade delete when related company job record is deleted

            // Foreign key constraint for employee_personal_id
            $table->foreign('employee_personal_id')
                ->references('emp_per_id')
                ->on('employee_personal_details')
                ->onDelete('cascade'); // Cascade delete when employee personal details are deleted

            // Timestamps for tracking creation and updates
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_jobs_dept_detail');
    }
};
