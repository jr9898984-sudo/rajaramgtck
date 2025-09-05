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
        Schema::create('advance_amount', function (Blueprint $table) {
            $table->id('advance_amount_id');
            $table->unsignedBigInteger('employee_id'); // Foreign key referencing employees table
            $table->string('month');
            $table->string('advance_purpose');
            $table->string('no_of_advance_installment');
            $table->date('postponements_advance_date');
            $table->string('postponements_granted');
            $table->date('date_of_total_amount_repaid');
            $table->string('remarks');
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
        Schema::dropIfExists('advance_amount');
    }
};
