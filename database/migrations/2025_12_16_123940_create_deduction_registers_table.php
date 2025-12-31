<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deduction_registers', function (Blueprint $table) {

            // Primary Key
            $table->bigIncrements('ded_reg_id');

            // Employee & Location
            $table->unsignedBigInteger('employee_personal_id'); // Example: 1973
            $table->unsignedBigInteger('state_id');
            $table->unsignedBigInteger('branch_id');

            // Wage & Deduction Details
            $table->date('wage_start_date');
            $table->date('wage_end_date');
            $table->decimal('wages_payable', 10, 2)->default(0);
            $table->decimal('amount_deducted', 10, 2)->default(0);

            $table->string('fault_for_which_deduction_made')->nullable();
            $table->date('date_of_deduction')->nullable();
            $table->longText('emp_cause')->nullable();

            // Month & Utilization
            $table->text('amount_deduction_utilized_purpose')->nullable();
            $table->date('date_of_utilization')->nullable();
            $table->decimal('balance_employer', 10, 2)->default(0);

            // Legal & Remarks
            $table->longText('acts_approved')->nullable();
            $table->text('remarks')->nullable();

            // Status
            $table->tinyInteger('is_active')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deduction_registers');
    }
};
