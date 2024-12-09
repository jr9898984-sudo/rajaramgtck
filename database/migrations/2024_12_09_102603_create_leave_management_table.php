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
        Schema::create('leave_management', function (Blueprint $table) {
            $table->id('leave_id'); // Primary key
            $table->string('employee_id')->unique(); //  foreign key constraint
            $table->string('leave_type')->nullable(); 
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('approval_status')->nullable(); 
            $table->integer('is_active')->default(1);
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('all__employee_details')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_management');
    }
};
