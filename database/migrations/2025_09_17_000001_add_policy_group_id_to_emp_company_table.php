<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('emp_company_table', function (Blueprint $table) {
            $table->unsignedBigInteger('policy_group_id')->nullable()->after('company_branch_id');
            $table->foreign('policy_group_id')->references('id')->on('policy_groups')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('emp_company_table', function (Blueprint $table) {
            $table->dropForeign(['policy_group_id']);
            $table->dropColumn('policy_group_id');
        });
    }
};
