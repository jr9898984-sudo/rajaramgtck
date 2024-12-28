<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id('attendance_id'); // Primary key
            $table->string('employee_id')->unique()->onDelete('cascade'); // Foreign key referencing employees table
            $table->date('date'); // Date of attendance
            $table->time('check_in'); // Check-in time
            $table->time('check_out'); // Check-out time
            $table->enum('status', ['Present', 'Absent', 'Late', 'On Leave']); // Attendance status
            $table->integer('is_active')->default(1);


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
