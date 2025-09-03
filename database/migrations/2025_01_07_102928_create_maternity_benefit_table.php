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
        Schema::create('maternity_benefit', function (Blueprint $table) {
            $table->id('maternity_id'); // Primary key
            $table->unsignedBigInteger('employee_id'); // Foreign key reference to employee
            $table->date('maternity_start_date'); // Maternity leave start date
            $table->date('maternity_end_date'); // Maternity leave end date
            $table->integer('days_of_laid_off'); // Total days of maternity leave
            $table->integer('days_of_not_employed'); // Benefit amount
            $table->date('discharge_date');
            $table->date('women_notice_date');
            $table->date('child_birth_date');
            $table->date('proof_of_delivery_date');
            $table->date('proof_illness_date');
            $table->date('maternit_benefit_paid_date');
            $table->date('subsequent_payment_date');
            $table->date('bonus_date');
            $table->date('wages_paid_date');
            $table->date('leave_granted_date'); 
            $table->string('nominated_person_name');
            $table->string('join_benefit_one_name');
         
            $table->string('maternity_remarks');
            $table->string('join_benefit_two_name');
          

            $table->timestamps();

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
        Schema::dropIfExists('maternity_benefit');
    }
};
