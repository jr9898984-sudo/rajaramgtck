<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('monthly_attendance_records', function (Blueprint $table) {
            $table->date('monthly_start_date')->nullable()->after('branch_code');
            $table->date('monthly_end_date')->nullable()->after('monthly_start_date');
        });
    }

    public function down()
    {
        Schema::table('monthly_attendance_records', function (Blueprint $table) {
            $table->dropColumn(['monthly_start_date', 'monthly_end_date']);
        });
    }
};
