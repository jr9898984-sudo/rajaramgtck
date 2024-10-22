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
            $table->integer('company_id');
            $table->integer('entity_categoty_id');
            $table->integer('branch_state_id');
            $table->integer('branch_city_id');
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
