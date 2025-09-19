<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpecialLeaveRulesTable extends Migration
{
    public function up()
    {
        Schema::create('special_leave_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_leave_policy_id');
            $table->integer('min_service_days')->nullable();
            $table->json('extra_conditions')->nullable();
            $table->timestamps();

            $table->foreign('company_leave_policy_id')
                ->references('id')->on('company_leave_policies')
                ->onDelete('cascade');
            $table->index('company_leave_policy_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('special_leave_rules');
    }
}
