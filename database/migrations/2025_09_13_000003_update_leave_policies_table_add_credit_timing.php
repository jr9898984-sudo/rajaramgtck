<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLeavePoliciesTableAddCreditTiming extends Migration
{
    public function up()
    {
        Schema::table('leave_policies', function (Blueprint $table) {
            $table->enum('leave_credit_timing', ['monthly', 'yearly'])->default('monthly')->after('carry_forward_limit');
            $table->enum('credit_for_new_joiner', ['monthly', 'yearly'])->default('monthly')->after('leave_credit_timing');
        });
    }

    public function down()
    {
        Schema::table('leave_policies', function (Blueprint $table) {
            $table->dropColumn('leave_credit_timing');
            $table->dropColumn('credit_for_new_joiner');
        });
    }
}
