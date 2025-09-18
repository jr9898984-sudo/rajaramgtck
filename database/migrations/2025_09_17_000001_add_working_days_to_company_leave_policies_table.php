<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWorkingDaysToCompanyLeavePoliciesTable extends Migration
{
    public function up()
    {
        Schema::table('company_leave_policies', function (Blueprint $table) {
            $table->unsignedTinyInteger('working_days')->default(6)->after('leave_type_id');
        });
    }

    public function down()
    {
        Schema::table('company_leave_policies', function (Blueprint $table) {
            $table->dropColumn('working_days');
        });
    }
}
