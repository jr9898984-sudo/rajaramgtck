<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::dropIfExists('policy_groups');
        Schema::create('policy_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('branch_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('branch_id')->references('branch_entity_id')->on('company_branch')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('policy_groups');
    }
};
