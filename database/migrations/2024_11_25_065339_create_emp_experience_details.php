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
        Schema::create('emp_experience_details', function (Blueprint $table) {
            $table->id('exp_id');
            $table->unsignedBigInteger('employee_personal_id');
            $table->string('company_name')->nullable();
            $table->string('job_title')->nullable();
            $table->date('date_of_joining')->nullable();
            $table->date('date_of_relieving')->nullable();
            $table->string('pincode')->nullable();
            $table->string('state_id')->nullable();
            $table->string('city_id')->nullable();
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
        Schema::dropIfExists('emp_experience_details');
    }
};
