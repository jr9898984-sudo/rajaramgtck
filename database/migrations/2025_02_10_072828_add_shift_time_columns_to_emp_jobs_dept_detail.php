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
        Schema::table('emp_jobs_dept_detail', function (Blueprint $table) {
            $table->time('shift_start_time')->nullable();
            $table->time('shift_end_time')->nullable();
            $table->integer('total_break_hours')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_jobs_dept_detail', function (Blueprint $table) {
            //
        });
    }
};
