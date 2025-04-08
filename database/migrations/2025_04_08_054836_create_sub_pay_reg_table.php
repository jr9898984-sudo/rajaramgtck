<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubPayRegTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('sub_pay_reg', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id');
            $table->unsignedBigInteger('pay_reg_id');
            $table->unsignedBigInteger('branch_entity_id');
            $table->decimal('BASIC', 15, 2)->nullable();
            $table->decimal('DA_VDA', 15, 2)->nullable();
            $table->decimal('H_R_A', 15, 2)->nullable();
            $table->decimal('CONV', 15, 2)->nullable();
            $table->decimal('H_R_A_ARREARS', 15, 2)->nullable();
            $table->decimal('MED_ALLOW', 15, 2)->nullable();
            $table->decimal('ATTENDANCE_BONUS', 15, 2)->nullable();
            $table->decimal('SPL_ALL', 15, 2)->nullable();
            $table->decimal('OT', 15, 2)->nullable();
            $table->decimal('NFH', 15, 2)->nullable();
            $table->decimal('MATERNITY_BENEFIT', 15, 2)->nullable();
            $table->decimal('OTHERS', 15, 2)->nullable();
            $table->decimal('SUSBSITENCE_ALLOWANCE_IF_ANY', 15, 2)->nullable();
            $table->decimal('EARNED_WAGES_TOTAL', 15, 2)->nullable();
            $table->decimal('ESI', 15, 2)->nullable();
            $table->decimal('PF', 15, 2)->nullable();
            $table->decimal('PT', 15, 2)->nullable();
            $table->decimal('TDS', 15, 2)->nullable();
            $table->string('SOCIETY')->nullable();
            $table->decimal('INSURANCE', 15, 2)->nullable();
            $table->decimal('SAL_ADV', 15, 2)->nullable();
            $table->decimal('FINES', 15, 2)->nullable();
            $table->decimal('DAMAGES_LOSS', 15, 2)->nullable();
            $table->decimal('OTHER_DEDUCTION', 15, 2)->nullable();
            $table->decimal('DEDUCTIONS_TOTAL', 15, 2)->nullable();
            $table->decimal('NET_PAYABLE', 15, 2)->nullable();
            $table->string('MODE_OF_PAYMENT_CASH_CHEQUE_NO')->nullable();
            $table->string('UNPAID_LWF')->nullable();
            $table->string('EARNED_CASHLESS_FORWARD')->nullable();
            $table->date('DATE_OF_PAYMENT')->nullable();
            $table->string('GRATUITY_NOMINY_NMAE')->nullable();
            $table->decimal('GRATUITY_AMOUNT', 15, 2)->nullable();
            $table->string('REMARKS')->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('sub_pay_reg');
    }
}
