<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $tables = [
            'pay_register',
            'attendance_register',
            'child_labour',
            'content_register',
            'contract_labour',
            'ease_compliance_lwf',
            'maternity_benefit',
            'suspension',
            'advance_amount',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    if (!Schema::hasColumn($table->getTable(), 'under_the_from_id')) {
                        $table->unsignedBigInteger('under_the_from_id')->nullable();
                    }
                });
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'pay_register',
            'attendance_register',
            'child_labour',
            'content_register',
            'contract_labour',
            'ease_compliance_lwf',
            'maternity_benefit',
            'suspension',
            'advance_amount',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    if (Schema::hasColumn($table->getTable(), 'under_the_from_id')) {
                        $table->dropColumn('under_the_from_id');
                    }
                });
            }
        }
    }
};
