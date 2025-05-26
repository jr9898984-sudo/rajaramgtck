<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUnpaidAccumulationsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('unpaid_accumulations', function (Blueprint $table) {
            $table->id('unpaid_accumulation_id');
            $table->unsignedBigInteger('employee_id');
            $table->text('unpaid_emp_details')->nullable();
            $table->date('unpaid_monthly_start_date')->nullable();
            $table->date('unpaid_monthly_end_date')->nullable();
            $table->integer('is_active')->default(1);
            $table->timestamps();
            $table->unsignedBigInteger('branch_entity_id')->nullable();

          
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unpaid_accumulations');
    }
}
