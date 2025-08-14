<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pdf_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('pdf_registrations', 'update_record_date')) {
                $table->date('update_record_date')
                      ->nullable()
                      ->after('employee_record');
            }

            if (!Schema::hasColumn('pdf_registrations', 'insert_record_date')) {
                $table->date('insert_record_date')
                      ->nullable()
                      ->after('update_record_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pdf_registrations', function (Blueprint $table) {
            if (Schema::hasColumn('pdf_registrations', 'update_record_date')) {
                $table->dropColumn('update_record_date');
            }

            if (Schema::hasColumn('pdf_registrations', 'insert_record_date')) {
                $table->dropColumn('insert_record_date');
            }
        });
    }
};
