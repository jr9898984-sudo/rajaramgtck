<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            // If column exists, modify it to longText and nullable
            if (Schema::hasColumn('sub_pay_reg', 'INSTALLMENTS')) {
                $table->longText('INSTALLMENTS')->nullable()->change();
            } else {
                $table->longText('INSTALLMENTS')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->dropColumn('INSTALLMENTS');
        });
    }
};
