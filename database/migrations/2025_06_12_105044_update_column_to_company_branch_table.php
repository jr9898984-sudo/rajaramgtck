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
        Schema::table('company_branch', function (Blueprint $table) {
              $table->time('working_from_time')->nullable()->change();
            $table->time('working_to_time')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('company_branch', function (Blueprint $table) {
            $table->string('working_from_time', 10)->nullable()->change();
            $table->string('working_to_time', 10)->nullable()->change();       
         });
    }
};
