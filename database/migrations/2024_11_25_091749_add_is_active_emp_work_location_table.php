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
        //


        Schema::table('emp_work_location', function (Blueprint $table) {
            $table->integer('is_active')->default(1); // Indicates if the record is active

       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('emp_work_location', function (Blueprint $table) {
            //
        });
    }
};
