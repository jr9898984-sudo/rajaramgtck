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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id('payroll_id'); // Primary Key
            $table->string('employee_id')->unique();
            $table->string('payroll_month')->nullable();
            $table->bigInteger('gross_salary')->nullable();
            $table->bigInteger('deductions')->nullable();
            $table->bigInteger('net_salary')->nullable(); 
            $table->date('pay_date')->nullable(); 
            $table->integer('is_active')->default(1);
            $table->timestamps();

            $table->foreign('employee_id')
                  ->references('id')
                  ->on('all__employee_details')
                  ->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
