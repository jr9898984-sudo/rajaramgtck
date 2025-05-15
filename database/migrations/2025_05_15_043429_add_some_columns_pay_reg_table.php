<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->date('SAL_ADV_DATE')->nullable()->after('SAL_ADV');
            $table->date('WAGES_ARREARS')->nullable()->after('SAL_ADV_DATE'); // adjusted position
            $table->date('OT_ARREARS')->nullable()->after('WAGES_ARREARS');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->dropColumn(['SAL_ADV_DATE', 'WAGES_ARREARS', 'OT_ARREARS']);
        });
    }
};
