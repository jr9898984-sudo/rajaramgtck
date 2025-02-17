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
        Schema::table('advance_amount', function (Blueprint $table) {
            $table->string('month')->nullable()->change();
            $table->string('advance_purpose')->nullable()->change();
            $table->integer('no_of_advance_installment')->nullable()->change();
            $table->date('postponements_advance_date')->nullable()->change();
            $table->string('postponements_granted')->nullable()->change();
            $table->string('advance_amount_paid')->nullable()->change();
            $table->date('advance_amount_date')->nullable()->change();
            $table->date('date_of_total_amount_repaid')->nullable()->change();
            $table->string('remarks')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advance_amount', function (Blueprint $table) {
            //
        });
    }
};
