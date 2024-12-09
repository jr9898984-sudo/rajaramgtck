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
        Schema::table('attendance_records', function (Blueprint $table) {
            // Change the 'employee_id' column type from string to unsignedBigInteger
            $table->unsignedBigInteger('employee_id')->change();
            $table->string('common_id_emp_details'); // Changed 'comman_id_emp_details' to 'common_id_emp_details'
            $table->string('phonenumber')->unique();
            $table->date('date_of_birth'); // Changed from string to date type

            // Add a foreign key constraint to the 'employee_id' column
            $table->foreign('employee_id')->references('id')->on('all_employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_records', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['employee_id']);

            // Optionally, change the column type back to string if needed
            $table->string('employee_id')->change();
        });
    }
};
