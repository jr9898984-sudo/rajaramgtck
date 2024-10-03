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
            $table->increments('branch_entity_id'); // Auto-incrementing primary key
            $table->string('company_entity_id');
            $table->string('registered_office_address');
            $table->string('branch_address');
            $table->string('branch_code');
            $table->string('branch_name');
            $table->string('branch_state');
            $table->string('branch_city');
            $table->integer('number_of_states');
            $table->integer('number_of_branch_offices');
            $table->string('gst_number');
            $table->string('pf_code_number')->nullable();
            $table->string('pan')->nullable();
            $table->string('lin_number')->nullable();
            $table->string('tan')->nullable();
            $table->date('incorporation_date');
            $table->date('commencement_date');
            $table->integer('number_of_employees');
            $table->integer('number_of_contractors');
            $table->integer('number_of_contract_employees');
            $table->string('location_code');
            $table->timestamps();
            
            // Set primary key explicitly
            $table->primary('branch_entity_id');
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
