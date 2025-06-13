<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToCompanyBranchTable extends Migration
{
    public function up()
    {
        Schema::table('company_branch', function (Blueprint $table) {
            if (!Schema::hasColumn('company_branch', 'working_from_time')) {
                $table->time('working_from_time')->nullable();
            }

         
            if (!Schema::hasColumn('company_branch', 'interval_from_time')) {
                $table->time('interval_from_time')->nullable();
            }

            if (!Schema::hasColumn('company_branch', 'interval_to_time')) {
                $table->time('interval_to_time')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('company_branch', function (Blueprint $table) {
            if (Schema::hasColumn('company_branch', 'working_from_time')) {
                $table->dropColumn('working_from_time');
            }

            if (Schema::hasColumn('company_branch', 'interval_from_time')) {
                $table->dropColumn('interval_from_time');
            }

            if (Schema::hasColumn('company_branch', 'interval_to_time')) {
                $table->dropColumn('interval_to_time');
            }
        });
    }
}
