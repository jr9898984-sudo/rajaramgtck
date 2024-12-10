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
        Schema::create('salary_components', function (Blueprint $table) {
            $table->id('salary_component_id'); // Primary Key
            $table->unsignedBigInteger('payroll_id');
            $table->string('component_type')->nullable();
            $table->bigInteger('amount')->nullable();
            $table->integer('is_active')->default(1);
            $table->timestamps();

            $table->foreign('payroll_id')
                  ->references('payroll_id') // Assuming `emp_company_job_id` is the primary key of the related company jobs table
                  ->on('payrolls') // Ensure this is the correct table name for the company job table
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_components');
    }
};
