<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIntervalTimeColumnsToCompanyBranchTable extends Migration
{
    public function up()
    {
        Schema::table('company_branch', function (Blueprint $table) {
            $table->time('interval_from_time')->nullable()->after('working_from_time');
            $table->time('interval_to_time')->nullable()->after('interval_from_time');
        });
    }

    public function down()
    {
        Schema::table('company_branch', function (Blueprint $table) {
            $table->dropColumn(['interval_from_time', 'interval_to_time']);
        });
    }
}
