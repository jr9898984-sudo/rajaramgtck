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
        Schema::create('emp_job_detail', function (Blueprint $table) {
            $table->id('job_id'); // Creates an auto-incrementing primary key named 'job_detail_id'
            $table->integer('employee_id')->unique(); // Assuming this should be unique and not nullable
            
            $table->string('company_id'); // Corrected from 'company_id()'
            $table->string('company_entity_id');
            $table->string('company_branch_id'); // Corrected from 'company_btranch_id()'

            $table->string('department')->nullable();
            $table->string('grade')->nullable();
            $table->string('band')->nullable();
            $table->string('designation')->nullable();
            $table->string('reporting_manager_name')->nullable();
            $table->string('work_location')->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'internship'])->nullable();
            $table->enum('employee_status', ['0', '1'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_job_detail');
    }
};
