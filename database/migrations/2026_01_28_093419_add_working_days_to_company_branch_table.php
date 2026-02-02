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
        if (!Schema::hasColumn('company_branch', 'working_days')) {
            Schema::table('company_branch', function (Blueprint $table) {
                $table->integer('working_days')->nullable()->after('branch_state_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('company_branch', 'working_days')) {
            Schema::table('company_branch', function (Blueprint $table) {
                $table->dropColumn('working_days');
            });
        }
    }
};
