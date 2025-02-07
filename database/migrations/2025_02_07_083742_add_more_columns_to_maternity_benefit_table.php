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
            $table->date('leave_sanctioned_date')->nullable();
            $table->date('leave_rejected_date')->nullable();
            $table->integer('leave_compensation_paid')->nullable();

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
