<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('maternity_benefit', function (Blueprint $table) {
           
            $table->integer('days_of_laid_off')->nullable()->change(); // Make nullable
            $table->integer('days_of_not_employed')->nullable()->change(); // Make nullable
            $table->date('discharge_date')->nullable()->change(); // Make nullable
            $table->date('women_notice_date')->nullable()->change(); // Make nullable
            $table->date('child_birth_date')->nullable()->change(); // Make nullable
            $table->date('proof_of_delivery_date')->nullable()->change(); // Make nullable
            $table->date('proof_illness_date')->nullable()->change(); // Make nullable
            $table->date('maternit_benefit_paid_date')->nullable()->change(); // Make nullable
            $table->date('subsequent_payment_date')->nullable()->change(); // Make nullable
            $table->date('bonus_date')->nullable()->change(); // Make nullable
            $table->date('wages_paid_date')->nullable()->change(); // Make nullable
            $table->date('leave_granted_date')->nullable()->change(); // Make nullable
            $table->string('nominated_person_name')->nullable()->change(); // Make nullable
            $table->string('join_benefit_one_name')->nullable()->change(); // Make nullable
            $table->string('maternity_remarks')->nullable()->change(); // Make nullable
            $table->string('join_benefit_two_name')->nullable()->change(); // Make nullable
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('maternity_benefit', function (Blueprint $table) {
            $table->date('maternity_start_date')->nullable(false)->change();
            $table->date('maternity_end_date')->nullable(false)->change();
            $table->integer('days_of_laid_off')->nullable(false)->change();
            $table->integer('days_of_not_employed')->nullable(false)->change();
            $table->date('discharge_date')->nullable(false)->change();
            $table->date('women_notice_date')->nullable(false)->change();
            $table->date('child_birth_date')->nullable(false)->change();
            $table->date('proof_of_delivery_date')->nullable(false)->change();
            $table->date('proof_illness_date')->nullable(false)->change();
            $table->date('maternit_benefit_paid_date')->nullable(false)->change();
            $table->date('subsequent_payment_date')->nullable(false)->change();
            $table->date('bonus_date')->nullable(false)->change();
            $table->date('wages_paid_date')->nullable(false)->change();
            $table->date('leave_granted_date')->nullable(false)->change();
            $table->string('nominated_person_name')->nullable(false)->change();
            $table->string('join_benefit_one_name')->nullable(false)->change();
            $table->string('maternity_remarks')->nullable(false)->change();
            $table->string('join_benefit_two_name')->nullable(false)->change();
        });
    }
};
