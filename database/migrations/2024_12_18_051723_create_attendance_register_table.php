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
        Schema::create('attendance_register', function (Blueprint $table) {
            $table->id('attendance_reg_id'); // Primary key
            $table->unsignedBigInteger('employee_id'); // Foreign key referencing employees table
            $table->json('emp_details');
            $table->date('monthly_start_date');
            $table->date('monthly_end_date');
            $table->integer('is_active')->default(1);
            $table->timestamps();

            // Define the foreign key constraint for employee_id
            $table->foreign('employee_id') // Foreign key on employee_id
                  ->references('employee_personal_id') // References the id column in the all_employees table
                  ->on('emp_company_table') // The related table
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_register');
    }
};
