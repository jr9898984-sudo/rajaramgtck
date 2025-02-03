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
        Schema::table('suspension', function (Blueprint $table) {
            $table->string('nature_of_misconduct')->nullable()->change();
            $table->date('date_of_suspension')->nullable()->change();
            $table->date('commencement_start_date')->nullable()->change();
            $table->date('commencement_end_date')->nullable()->change();
            $table->string('result_of_enquiry')->nullable()->change();
            $table->string('percentage_subsistance_allowance')->nullable()->change();
            $table->bigInteger('amount_of_subsistance_allowance_paid')->nullable()->change();
            $table->string('suspension_remarks')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suspension', function (Blueprint $table) {
            //
        });
    }
};
