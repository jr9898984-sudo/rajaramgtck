<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWageDueToPayRegTable extends Migration
{
    public function up()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->decimal('WAGE_DUE', 10, 2)->nullable()->after('NET_PAYABLE');
        });
    }

    public function down()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->dropColumn('WAGE_DUE');
        });
    }
}
