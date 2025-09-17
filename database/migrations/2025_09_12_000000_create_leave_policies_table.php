<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeavePoliciesTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('leave_policies');
        Schema::create('leave_policies', function (Blueprint $table) {
            $table->id();
            $table->integer('branch_id');
            $table->enum('working_days', [5, 6]);
            $table->string('leave_type'); // e.g. 'casual', 'sick', 'earned'
            $table->enum('credit_method', ['after_month', 'together']);
            $table->integer('min_days_for_earned')->default(15);
            $table->float('earned_leave_for_20')->default(1.5);
            $table->float('earned_leave_for_15')->default(1);
            $table->float('casual_sick_per_month')->default(1);
            $table->timestamps();

           // $table->foreign('branch_id')->references('branch_entity_id')->on('company_branch')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('leave_policies');
    }
}
