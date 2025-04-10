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
        Schema::create('sub_attendance_reg', function (Blueprint $table) {
            $table->id(); // Primary key

            $table->unsignedBigInteger('employee_id');         // Foreign key to employees table
            $table->unsignedBigInteger('attendance_id');       // Reference to master attendance or type
            $table->unsignedBigInteger('branch_entity_id');    // Reference to branch_entities table
            $table->date('attendance_date');                   // Date of attendance
            $table->string('attendance_status')->nullable();    // Present, Absent, etc.
            $table->integer('carry_forward_leave')->nullable(); // Carry forward leave balance

            $table->integer('is_active')->default(1);           // Active flag: 1 = active, 0 = inactive
            $table->timestamps();                               // created_at and updated_at

          
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_attendance_reg');
    }
};
