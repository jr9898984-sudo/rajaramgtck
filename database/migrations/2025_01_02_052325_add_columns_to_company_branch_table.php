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
        Schema::table('company_branch', function (Blueprint $table) {
            //
            $table->string('reg_no')->nullable();
            $table->string('emp_name')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('Emp_mail')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_branch', function (Blueprint $table) {
            //
        });
    }
};
