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
        Schema::create('company_entity', function (Blueprint $table) {
            $table->string('company_entity_id')->unique()->index();
            $table->integer('company_id')->index();
            $table->string('group_name')->nullable();
            $table->string('company_type')->nullable();
            $table->string('entity_name')->nullable();
            $table->text('registered_office_address')->nullable();
            $table->string('branch_address')->nullable();
            $table->string('branch_code')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('branch_state')->nullable();
            $table->integer('number_of_states')->nullable();
            $table->integer('number_of_branch_offices')->nullable();
            $table->string('gst_number')->nullable();
            $table->string('pf_code_number')->nullable();
            $table->string('pan')->nullable();
            $table->string('lin_number')->nullable();
            $table->string('tan')->nullable();
            $table->date('incorporation_date')->nullable();
            $table->date('commencement_date')->nullable();
            $table->string('entity_type')->nullable();
            $table->string('entity_category')->nullable();
            $table->integer('number_of_employees')->nullable();
            $table->integer('number_of_contractors')->nullable();
            $table->integer('number_of_contract_employees')->nullable();
            $table->string('nature_of_work')->nullable();
            $table->string('director_name')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_entity');
    }
};
