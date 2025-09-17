<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyLeavePoliciesTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('company_leave_policies');
        Schema::create('company_leave_policies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('leave_type_id');

            // Credit & accrual rules
            $table->enum('credit_method', ['after_month','together','after_year'])->default('after_month');
            $table->enum('leave_credit_timing', ['monthly','yearly'])->default('monthly');
            $table->enum('credit_for_new_joiner', ['monthly','yearly','after_probation','none'])->default('monthly');

            // Eligibility
            $table->integer('min_service_days')->nullable();
            $table->integer('min_service_months')->nullable();
            $table->boolean('probation_excluded')->default(false);

            // Leave allocations
            $table->decimal('total_leave', 5, 2)->nullable();
            $table->decimal('casual_sick_per_month', 5, 2)->nullable();

            // Carry forward rules
            $table->boolean('carry_forward')->default(false);
            $table->decimal('carry_forward_limit', 5, 2)->nullable();

            $table->timestamps();


            $table->foreign('leave_type_id')
                ->references('id')->on('leave_types')
                ->onDelete('restrict');

            $table->unique(['branch_id', 'leave_type_id'], 'uniq_branch_leave_type');
            $table->index(['branch_id']);
            $table->index(['leave_type_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_leave_policies');
    }
}
