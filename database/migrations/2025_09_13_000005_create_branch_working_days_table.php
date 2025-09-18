<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBranchWorkingDaysTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('branch_working_days');
        Schema::create('branch_working_days', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->decimal('working_days_per_week', 3, 1); // e.g., 5.0, 5.5, 6.0
            $table->timestamps();


            $table->index('branch_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('branch_working_days');
    }
}
