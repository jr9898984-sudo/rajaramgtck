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
        Schema::create('leave_management', function (Blueprint $table) {
            
            $table->id('leave_id'); // Primary key
            $table->unsignedBigInteger('employee_id'); // Foreign key referencing employees table
            $table->string('leave_type')->nullable(); 
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('approval_status')->nullable(); 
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
        Schema::dropIfExists('leave_management');
    }
};
