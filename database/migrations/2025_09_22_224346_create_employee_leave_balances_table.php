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
        Schema::dropIfExists('employee_leave_balances');
        Schema::create('employee_leave_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_personal_id'); // FK to emp_company_table
            $table->unsignedBigInteger('company_leave_policy_id'); // FK to company_leave_policies
            $table->year('year');
            $table->unsignedTinyInteger('month')->nullable(); // NULL if yearly
            $table->decimal('balance', 5, 2)->default(0);
            $table->timestamp('credited_on')->nullable();
            $table->timestamps();

            $table->foreign('employee_personal_id')
                ->references('employee_personal_id')->on('emp_company_table')
                ->onDelete('cascade');
            $table->foreign('company_leave_policy_id')
                ->references('id')->on('company_leave_policies')
                ->onDelete('cascade');

            $table->unique(['employee_personal_id', 'company_leave_policy_id', 'year', 'month'], 'unique_balance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_leave_balances');
    }
};
