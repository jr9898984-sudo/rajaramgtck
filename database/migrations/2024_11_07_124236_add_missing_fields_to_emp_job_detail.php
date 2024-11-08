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
            // Adding the required columns
            $table->string('business_unit')->nullable();  // Business unit column
            $table->string('pf_number')->nullable();  // PF number column
            $table->string('uan_number')->nullable();  // UAN number column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_job_detail', function (Blueprint $table) {
            // Drop the columns if migrating down
            $table->dropColumn(['business_unit', 'pf_number', 'uan_number']);
        });
    }
};
