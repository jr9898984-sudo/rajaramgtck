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
        Schema::create('all__employee_details', function (Blueprint $table) {
            $table->string('id')->primary(); // Corrected primary key
            $table->integer('company_id');
            $table->integer('company_entity_id');
            $table->integer('branch_entity_id'); 
            $table->string('common_id_emp_details'); // Column name corrected
            $table->string('phonenumber')->unique();
            $table->date('date_of_birth'); // Changed from string to date type
            $table->string('name');
            $table->string('email')->unique();
            $table->string('designation');
            $table->enum('employment_status', ['Active', 'On Leave', 'Terminated'])->default('Active');
            $table->date('joined_date');
            $table->integer('is_active')->default(1); // Changed from integer to boolean
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('all__employee_details');
    }
};
