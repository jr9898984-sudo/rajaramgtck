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
            if (Schema::hasColumn($table, 'under_the_form_id')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropColumn('under_the_form_id');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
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
            Schema::table($table, function (Blueprint $table) {
                $table->unsignedBigInteger('under_the_form_id')->nullable()->after('state_id');
            });
        }
    }
};
