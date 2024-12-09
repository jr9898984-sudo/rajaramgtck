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
        Schema::create('attendance_cycles', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
            $table->integer('company_id');
            $table->integer('company_entity_id');
            $table->integer('branch_entity_id'); 
            $table->date('start_date'); // The start date of the cycle
            $table->date('end_date'); // The end date of the cycle
            $table->enum('status', ['Active', 'Inactive'])->default('Active'); // Status of the cycle
           
            $table->string('employee_id');
            $table->foreign('employee_id') // Foreign key on employee_id
                  ->references('id') // References the id column in the all_employees table
                  ->on('all_employees') // The related table
                  ->onDelete('cascade'); // Optional: deletes attendance cycles if the employee is deleted

            $table->integer('is_active')->default(1); // Changed from integer to boolean

            $table->timestamps(); // Created at and Updated at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_cycles');
    }
};
