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
        Schema::create('ease_compliance_lwf', function (Blueprint $table) {
            $table->id('ease_compliance_id');
            $table->unsignedBigInteger('employee_id'); // Foreign key referencing employees table
            $table->unsignedBigInteger('branch_entity_id');
            $table->string('category');
            $table->integer('is_active')->default(1);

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
        Schema::dropIfExists('ease_compliance_lwf');
    }
};
