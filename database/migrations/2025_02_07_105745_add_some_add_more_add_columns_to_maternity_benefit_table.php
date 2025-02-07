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
            $table->date('miscarriage_leave_sanctioned_date')->nullable();
            $table->date('miscarriage_leave_rejected_date')->nullable();
            $table->integer('miscarriage_leave_compensation_paid')->nullable();
            $table->date('confinement_leave_sanctioned_date')->nullable();
            $table->date('confinement_leave_rejected_date')->nullable();
            $table->integer('confinement_leave_compensation_paid')->nullable();
            $table->date('illness_leave_sanctioned_date')->nullable();
            $table->date('illness_leave_rejected_date')->nullable();
            $table->integer('illness_leave_compensation_paid')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maternity_benefit', function (Blueprint $table) {
            //
        });
    }
};
