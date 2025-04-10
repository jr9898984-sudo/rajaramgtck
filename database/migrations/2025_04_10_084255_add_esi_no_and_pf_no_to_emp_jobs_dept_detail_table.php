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
        Schema::table('emp_jobs_dept_detail', function (Blueprint $table) {
            $table->string('esi_no')->nullable()->after('position_end_date'); // replace 'last_existing_column' with the actual last column name
            $table->string('pf_no')->nullable()->after('esi_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_jobs_dept_detail', function (Blueprint $table) {
            $table->dropColumn(['esi_no', 'esi_no']);
        });
    }
};
