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
        Schema::create('employee_status', function (Blueprint $table) {
            $table->id('employee_status_id'); // Auto-incrementing primary key
            $table->integer('branch_entity_id'); // Name of the child
            $table->string('branch_code'); // Name of the child
            $table->unsignedBigInteger('employee_id');
            $table->integer('compensation_amount')->nullable(); // Month and year
            $table->string('employee_status')->nullable(); // Father's name
            $table->timestamps(); // Created and updated timestamps

            $table->foreign('employee_id') // Foreign key on employee_id
            ->references('employee_personal_id') // References the id column in the all_employees table
            ->on('emp_company_table') // The related table
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_status');
    }
};
