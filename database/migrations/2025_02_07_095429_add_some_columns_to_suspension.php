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
        Schema::table('suspension', function (Blueprint $table) {
            $table->date('date_of_offence')->nullable();
            $table->string('subsistence_allowance_period')->nullable();
            $table->string('punishment')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suspension', function (Blueprint $table) {
            //
        });
    }
};
