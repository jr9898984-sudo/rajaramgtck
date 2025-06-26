<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->decimal('other_allowance_due', 10, 2)->nullable();
            $table->decimal('total_due', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->dropColumn(['other_allowance_due', 'total_due']);
        });
    }
};
