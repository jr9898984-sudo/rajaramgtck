<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEarnedLeaveAccrualRulesTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('earned_leave_accrual_rules');
        Schema::create('earned_leave_accrual_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_leave_policy_id');
            $table->integer('min_working_days');
            $table->decimal('earned_leave', 5, 2);
            $table->timestamps();

            $table->foreign('company_leave_policy_id')
                ->references('id')->on('company_leave_policies')
                ->onDelete('cascade');

            $table->unique(['company_leave_policy_id', 'min_working_days'], 'uniq_policy_min_days');
            $table->index(['company_leave_policy_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('earned_leave_accrual_rules');
    }
}
