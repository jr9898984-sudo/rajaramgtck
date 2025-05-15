<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EditSomeColumnsInPayRegTable extends Migration
{
    public function up()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->integer('WAGES_ARREARS')->nullable()->change();
            $table->integer('OT_ARREARS')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            // Revert to previous type if needed. Example: string
            $table->string('WAGES_ARREARS')->nullable()->change();
            $table->string('OT_ARREARS')->nullable()->change();
        });
    }
}
