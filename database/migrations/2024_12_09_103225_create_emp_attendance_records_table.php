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
        Schema::create('emp_attendance_records', function (Blueprint $table) {
            $table->id('emp_attendance_record_id'); // Primary key
            $table->string('employee_id'); // Foreign key referencing employees table
            $table->date('date'); // Date of attendance
            $table->time('check_in'); // Check-in time
            $table->time('check_out'); // Check-out time
            $table->enum('status', ['Present', 'Absent', 'Late', 'On Leave']); // Attendance status
            $table->integer('is_active')->default(1);
            $table->timestamps();

            // Define the foreign key constraint for employee_id
            $table->foreign('employee_id') // Foreign key on employee_id
                  ->references('id') // References the id column in the all_employees table
                  ->on('all__employee_details') // The related table
                  ->onDelete('cascade'); // Optional: deletes attendance records if the employee is deleted
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_attendance_records');
    }
};
