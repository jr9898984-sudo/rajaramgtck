<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('policy_group_leave_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('policy_group_id');
            $table->unsignedBigInteger('company_leave_policy_id');
            $table->timestamps();

            $table->foreign('policy_group_id')->references('id')->on('policy_groups')->onDelete('cascade');
            $table->foreign('company_leave_policy_id')->references('id')->on('company_leave_policies')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('policy_group_leave_types');
    }
};
