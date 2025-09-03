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
        Schema::create('suspension', function (Blueprint $table) {
            $table->id('suspension_id');
            $table->unsignedBigInteger('employee_id'); // Foreign key referencing employees table
            $table->string('nature_of_misconduct');
            $table->date('date_of_suspension');
            $table->date('commencement_start_date');
            $table->date('commencement_end_date');
            $table->string('result_of_enquiry');
            $table->string('percentage_subsistance_allowance');
            $table->bigInteger('amount_of_subsistance_allowance_paid');
            $table->string('suspension_remarks');
            $table->integer('is_active')->default(1);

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
        Schema::dropIfExists('suspension');
    }
};
