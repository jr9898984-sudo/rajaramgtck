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
        Schema::create('contract_labour', function (Blueprint $table) {
            $table->id('contract_labour_id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('company_entity_id');
            $table->unsignedBigInteger('branch_entity_id');
            $table->string('contract_labour_name')->nullable(); // Foreign key referencing employees table
            $table->string('contract_labour_address')->nullable();
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->string('nature_of_work')->nullable();
            $table->integer('no_of_contract_workmen_employed')->nullable();
            $table->integer('no_of_days_worked')->nullable();
            $table->integer('no_of_mandays_worked')->nullable();
            $table->integer('is_active')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_labour');
    }
};
