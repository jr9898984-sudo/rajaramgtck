<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deduction_registers', function (Blueprint $table) {

            $table->decimal('bonus_exgratia_amount', 10, 2)->nullable()->after('remarks');
            $table->decimal('other_bonus_paid', 10, 2)->nullable()->after('bonus_exgratia_amount');
            $table->decimal('total_bonus_paid', 10, 2)->nullable()->after('other_bonus_paid');

            $table->date('bonus_paid_date')->nullable()->after('total_bonus_paid');

            $table->decimal('bonus_advance_amount', 10, 2)->nullable()->after('bonus_paid_date');
            $table->date('bonus_advance_date')->nullable()->after('bonus_advance_amount');

            $table->decimal('income_tax_deducted', 10, 2)->nullable()->after('bonus_advance_date');
        });
    }

    public function down(): void
    {
        Schema::table('deduction_registers', function (Blueprint $table) {
            $table->dropColumn([
                'bonus_exgratia_amount',
                'other_bonus_paid',
                'total_bonus_paid',
                'bonus_paid_date',
                'bonus_advance_amount',
                'bonus_advance_date',
                'income_tax_deducted',
            ]);
        });
    }
};
