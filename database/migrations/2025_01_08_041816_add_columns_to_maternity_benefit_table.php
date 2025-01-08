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

            $table->date('pregnancy_proof_date')->nullable();
            $table->date('date_of_leave_granted')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('company_entity_id')->nullable();
            $table->unsignedBigInteger('company_branch_id')->nullable();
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
