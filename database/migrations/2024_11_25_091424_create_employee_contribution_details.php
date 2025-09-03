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
        Schema::create('employee_contribution_details', function (Blueprint $table) {
            $table->id('contribution_id'); // Primary Key: fund_contribution_id
            $table->unsignedBigInteger('employee_personal_id'); // Emp company job ID

            $table->unsignedBigInteger('employee_personal_id');
            $table->enum('pf_type', ['PFR', 'PFUN', 'PFBR'])->nullable(); // PF type (PFR, PFUN, PFBR)
            $table->string('current_pf_number')->nullable(); // Current PF Number
            $table->string('uan_number')->nullable(); // UAN Number
            $table->string('esic_number')->nullable(); // ESIC Number
            $table->integer('is_member_of_pension_fund')->default(0); // Indicates if the record is a member of pension fund
            $table->integer('is_active')->default(1); // Indicates if the record is active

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
        Schema::dropIfExists('employee_contribution_details');
    }
};
