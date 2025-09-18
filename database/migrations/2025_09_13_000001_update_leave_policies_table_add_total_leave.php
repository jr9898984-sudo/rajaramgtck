<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLeavePoliciesTableAddTotalLeave extends Migration
{
    public function up()
    {
        Schema::table('leave_policies', function (Blueprint $table) {
            // Add total_leave column
            $table->float('total_leave')->nullable()->after('casual_sick_per_month');
            // Remove old columns if they exist
            if (Schema::hasColumn('leave_policies', 'total_leave_for_5_days')) {
                $table->dropColumn('total_leave_for_5_days');
            }
            if (Schema::hasColumn('leave_policies', 'total_leave_for_6_days')) {
                $table->dropColumn('total_leave_for_6_days');
            }
        });
    }

    public function down()
    {
        Schema::table('leave_policies', function (Blueprint $table) {
            $table->dropColumn('total_leave');
            $table->float('total_leave_for_5_days')->nullable()->after('casual_sick_per_month');
            $table->float('total_leave_for_6_days')->nullable()->after('total_leave_for_5_days');
        });
    }
}
