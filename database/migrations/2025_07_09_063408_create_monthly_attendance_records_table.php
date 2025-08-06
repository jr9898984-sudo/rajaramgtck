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
        Schema::create('monthly_attendance_records', function (Blueprint $table) {
            $table->id();
            
            $table->string('branch_code');
            $table->string('employee_id');
        
            $table->decimal('eages_fixed_including_vda', 10, 2);

            $table->integer('absent');
            $table->integer('present');
            $table->integer('leaves')->nullable();
            $table->integer('holiday');

            $table->integer('no_of_payable_days');
            $table->decimal('total_ot_hours_worked', 8, 2)->nullable();
            $table->integer('carry_forward_leave')->nullable();
            $table->text('remarks')->nullable();

            $table->time('ot_from_time')->nullable();
            $table->time('ot_to_time')->nullable();

            $table->date('date_of_application')->nullable();
            $table->string('date_of_application_status')->nullable();
            $table->integer('leave_due_at_beginning_of_year')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_attendance_records');
    }
};
