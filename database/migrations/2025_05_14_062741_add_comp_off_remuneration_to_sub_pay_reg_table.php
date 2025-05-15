<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompOffRemunerationToSubPayRegTable extends Migration
{
    public function up()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->decimal('comp_off_remuneration', 10, 2)->nullable();
        });
    }

    public function down()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->dropColumn('comp_off_remuneration');
        });
    }
}
