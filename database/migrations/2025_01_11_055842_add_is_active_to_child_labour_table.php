<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsActiveToChildLabourTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('child_labour', function (Blueprint $table) {
            // Adding the 'is_active' column
            $table->integer('is_active')->default(1); // Default is 1, meaning active by default
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('child_labour', function (Blueprint $table) {
            // Dropping the 'is_active' column
            $table->dropColumn('is_active');
        });
    }
}
