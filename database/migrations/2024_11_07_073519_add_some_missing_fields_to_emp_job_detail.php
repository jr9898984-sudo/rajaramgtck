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
        Schema::table('emp_job_detail', function (Blueprint $table) {
            //

            $table->integer('years_of_experience')->nullable();
            $table->date('group_date_of_joining')->nullable();
            $table->string('international_worker')->nullable();
            $table->string('education_qualification')->nullable();
            $table->date('entity_date_of_joining')->nullable();
            $table->string('working_location_code')->nullable();
            $table->string('working_location_name')->nullable();
            $table->string('working_state')->nullable();
            $table->string('working_city')->nullable();
            $table->string('working_zone')->nullable();
            $table->string('statutory_state')->nullable(); // Statutory State
            $table->string('statutory_city')->nullable(); // Statutory City
            $table->string('statutory_location_code')->nullable(); // Statutory Location Code
            $table->string('statutory_location_name')->nullable(); // Statutory Location Name
            $table->string('statutory_zone')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('pf_type')->nullable();
            $table->boolean('uan_linked')->default(false);
            $table->string('esic_number')->nullable();
            $table->date('date_of_resignation')->nullable();
            $table->date('date_of_last_working_day')->nullable();
            $table->enum('reason_for_resignation', ['Resignation', 'Absconding', 'Immediate Termination', 'Personal', 'Death'])->nullable();
            $table->string('pension_fund')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_job_detail', function (Blueprint $table) {
            //
        });
    }
};
