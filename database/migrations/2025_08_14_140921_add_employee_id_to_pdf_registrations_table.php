<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pdf_registrations', function (Blueprint $table) {
            $table->string('employee_id', 50)->nullable()->after('insert_record_date');
        });
    }

    public function down(): void
    {
        Schema::table('pdf_registrations', function (Blueprint $table) {
            $table->dropColumn('employee_id');
        });
    }
};
