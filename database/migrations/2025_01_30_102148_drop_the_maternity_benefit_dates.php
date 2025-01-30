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
            //
            $table->dropColumn([
                'confinement_start_date',
                'confinement_end_date',
                'miscarriage_start_date',
                'miscarriage_end_date',
                'illness_start_date',
                'illness_end_date'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maternity_benefit', function (Blueprint $table) {
            //
            $table->date('confinement_start_date')->nullable();
            $table->date('confinement_end_date')->nullable();
            $table->date('miscarriage_start_date')->nullable();
            $table->date('miscarriage_end_date')->nullable();
            $table->date('illness_start_date')->nullable();
            $table->date('illness_end_date')->nullable();
        });
    }
};
