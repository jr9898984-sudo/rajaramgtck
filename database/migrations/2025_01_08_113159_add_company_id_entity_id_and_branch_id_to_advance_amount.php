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
            $table->integer('company_id')->after('employee_id');
            $table->integer('company_entity_id')->after('company_id'); // Add company_entity_id field
            $table->integer('branch_entity_id')->after('company_entity_id'); 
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
