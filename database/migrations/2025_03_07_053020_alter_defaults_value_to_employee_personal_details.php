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
        Schema::table('employee_personal_details', function (Blueprint $table) {
            if (Schema::hasColumn('employee_personal_details', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other'])->default('other')->change();
            }
            if (Schema::hasColumn('employee_personal_details', 'physical_handicapped')) {
                $table->enum('physical_handicapped', ['yes', 'no'])->default('no')->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_personal_details', function (Blueprint $table) {
            //
        });
    }
};
