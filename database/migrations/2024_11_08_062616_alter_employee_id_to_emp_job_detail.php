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
        Schema::table('emp_job_detail', function (Blueprint $table) {
            // Drop existing unique constraint if it exists
            $table->dropUnique(['employee_id']);
            
            // Alter employee_id to string and add unique constraint
            $table->string('employee_id')->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_job_detail', function (Blueprint $table) {
            // Reverting employee_id back to its original type (integer here as an example)
            $table->integer('employee_id')->change();
            $table->dropUnique(['employee_id']);
        });
    }
};
