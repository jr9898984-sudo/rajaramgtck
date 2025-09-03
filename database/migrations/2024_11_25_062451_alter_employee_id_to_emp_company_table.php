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
        Schema::table('emp_company_table', function (Blueprint $table) {
            // Rename the column job_id to employee_personal_id
            $table->renameColumn('job_id', 'employee_personal_id');
            
            // Change data type of employee_id and add a unique constraint
            $table->string('employee_id')->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_company_table', function (Blueprint $table) {
            // Reverse the unique constraint and column type change for employee_id
            $table->string('employee_id')->change(); // You can set the old type here (e.g., integer or text)
            
            // Rename the column back from employee_personal_id to job_id
            $table->renameColumn('employee_personal_id', 'job_id');
        });
    }
};
