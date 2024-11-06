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
        Schema::table('company_branch', function (Blueprint $table) {
            $table->integer('no_of_on-roll_employees')->nullable();
            $table->integer('no_of_off-roll_employees')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_branch', function (Blueprint $table) {
            //
        });
    }
};
