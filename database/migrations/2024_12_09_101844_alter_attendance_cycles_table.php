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
        Schema::table('attendance_cycles', function (Blueprint $table) {
            // Change the 'employee_id' column type from string to unsignedBigInteger
            $table->string('employee_id')->change();

            // Add a foreign key constraint to the 'employee_id' column
          
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_cycles', function (Blueprint $table) {
          
        });
    }
};
