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
        // Add employee_record column if it doesn't exist
        if (!Schema::hasColumn('pdf_registrations', 'employee_record')) {
            Schema::table('pdf_registrations', function (Blueprint $table) {
                $table->string('employee_record')
                      ->nullable()
                      ->after('todate'); // place after 'todate' column
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop employee_record column if it exists
        if (Schema::hasColumn('pdf_registrations', 'employee_record')) {
            Schema::table('pdf_registrations', function (Blueprint $table) {
                $table->dropColumn('employee_record');
            });
        }
    }
};
