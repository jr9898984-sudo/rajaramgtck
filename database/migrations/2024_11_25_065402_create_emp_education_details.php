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
        Schema::create('emp_education_details', function (Blueprint $table) {
            $table->id('education_id');
            $table->unsignedBigInteger('employee_personal_id');
            $table->string('degree_name')->nullable();
            $table->string('college_name')->nullable();
            $table->string('branch_name')->nullable();
            $table->date('degree_joining_date')->nullable();
            $table->date('degree_ending_date')->nullable();
            $table->string('degree_status')->nullable();
            $table->string('cgpa')->nullable();
            $table->string('education_doc_path')->nullable();
            $table->integer('is_active')->default(1);
            $table->timestamps();

            // Foreign key constraint for employee_personal_id
            $table->foreign('employee_personal_id')
                ->references('emp_per_id')
                ->on('employee_personal_details')
                ->onDelete('cascade'); // Cascade delete when the employee's personal details are deleted
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_education_details');
    }
};
