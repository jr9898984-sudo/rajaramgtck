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
        Schema::create('master_holidays', function (Blueprint $table) {
            $table->id('holiday_id');
            $table->unsignedBigInteger('state_id');
            $table->string('holiday_name')->nullable();
            $table->date('date')->nullable();
            $table->string('holiday_type')->nullable();
            $table->integer('is_active')->default(1);
            $table->timestamps();

            // Foreign key constraint for employee_personal_id
            $table->foreign('state_id')
                ->references('id')
                ->on('states')
                ->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_holidays');
    }
};
