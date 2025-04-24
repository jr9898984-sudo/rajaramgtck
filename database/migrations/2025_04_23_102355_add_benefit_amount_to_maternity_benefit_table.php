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
        Schema::table('maternity_benefit', function (Blueprint $table) {
            $table->integer('benefit_amount_paid')->nullable()->after('maternit_benefit_paid_date');
            $table->integer('subsequent_amount_paid')->nullable()->after('subsequent_payment_date');
            $table->integer('bonus_paid')->nullable()->after('bonus_date');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maternity_benefit', function (Blueprint $table) {
            $table->dropColumn('benefit_amount_paid');
        });
    }
};
