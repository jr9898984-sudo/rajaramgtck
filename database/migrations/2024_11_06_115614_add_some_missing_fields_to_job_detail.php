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
        Schema::table('job_detail', function (Blueprint $table) {
            $table->integer('years_of_experience')->nullable();
            $table->string('employee_id')->nullable();
            $table->date('group_date_of_joining')->nullable();
            $table->string('international_worker')->nullable();
            $table->string('education_qualification')->nullable();
            $table->date('entity_date_of_joining')->nullable();
            $table->string('working_location_code')->nullable();
            $table->string('working_location_name')->nullable();
            $table->string('working_state')->nullable();
            $table->string('working_city')->nullable();
            $table->string('working_zone')->nullable();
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
        Schema::table('job_detail', function (Blueprint $table) {
            $table->dropColumn([
                'years_of_experience', 'employee_id', 'group_date_of_joining',
                'international_worker', 'education_qualification',
                'entity_date_of_joining', 'working_location_code', 'working_location_name',
                'working_state', 'working_city', 'working_zone',  'statutory_zone',
                'start_date', 'end_date', 'pf_type', 'uan_linked', 'esic_number', 
                'date_of_resignation', 'date_of_last_working_day', 'reason_for_resignation', 'pension_fund'
            ]);
        });
    }
};
