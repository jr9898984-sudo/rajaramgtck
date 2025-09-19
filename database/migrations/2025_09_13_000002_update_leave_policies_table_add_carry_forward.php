<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLeavePoliciesTableAddCarryForward extends Migration
{
    public function up()
    {
        Schema::table('leave_policies', function (Blueprint $table) {
            $table->boolean('carry_forward')->default(false)->after('total_leave');
            $table->float('carry_forward_limit')->nullable()->after('carry_forward');
        });
    }

    public function down()
    {
        Schema::table('leave_policies', function (Blueprint $table) {
            $table->dropColumn('carry_forward');
            $table->dropColumn('carry_forward_limit');
        });
    }
}
