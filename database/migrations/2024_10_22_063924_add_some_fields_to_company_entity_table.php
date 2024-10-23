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
        Schema::table('company_entity', function (Blueprint $table) {
            //
            $table->text('entity_reg_office_address')->nullable();
            $table->integer('entity_state_id');
            $table->integer('entity_city_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_entity', function (Blueprint $table) {
            //
        });
    }
};
