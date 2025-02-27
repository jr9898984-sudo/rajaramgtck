<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('emp_experience_details', function (Blueprint $table) {
            $table->integer('pincode')->after('date_of_relieving');
            $table->unsignedBigInteger('state_id')->after('pincode');
            $table->unsignedBigInteger('city_id')->after('state_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_experience_details', function (Blueprint $table) {
            //
        });
    }
};
