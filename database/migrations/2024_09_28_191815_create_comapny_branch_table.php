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
        Schema::create('company_branch', function (Blueprint $table) {
            $table->string('branch_entity_id')->unique()->index();
            $table->integer('company_entity_id')->index();
            $table->string('branch_name')->nullable();
            $table->text('registered_office_address')->nullable();
            $table->string('branch_address')->nullable();
            $table->string('branch_code')->nullable();
            $table->string('branch_state')->nullable();
            $table->string('branch_city')->nullable();
            $table->integer('number_of_states')->nullable();
            $table->integer('number_of_branch_offices')->nullable();
            $table->string('gst_number')->nullable();
            $table->string('pf_code_number')->nullable();
            $table->string('pan')->nullable();
            $table->string('lin_number')->nullable();
            $table->string('tan')->nullable();
            $table->date('incorporation_date')->nullable();
            $table->date('commencement_date')->nullable();
            $table->integer('number_of_employees')->nullable();
            $table->integer('number_of_contractors')->nullable();
            $table->integer('number_of_contract_employees')->nullable();
            $table->string('location_code')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations. 
     */
    public function down(): void
    {
        Schema::dropIfExists('company_branch');
    }
};
