<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Drop foreign key if it exists
        $fkName = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'advance_amount')
            ->where('COLUMN_NAME', 'employee_id')
            ->whereNotNull('REFERENCED_TABLE_NAME')
            ->value('CONSTRAINT_NAME');

        if ($fkName) {
            Schema::table('advance_amount', function (Blueprint $table) use ($fkName) {
                $table->dropForeign($fkName);
            });
        }

        // Step 2: Drop index if it exists
        $indexName = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'advance_amount')
            ->where('COLUMN_NAME', 'employee_id')
            ->value('INDEX_NAME');

        if ($indexName) {
            Schema::table('advance_amount', function (Blueprint $table) use ($indexName) {
                $table->dropIndex($indexName);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optional: recreate index and FK if needed
        Schema::table('advance_amount', function (Blueprint $table) {
            $table->index('employee_id', 'advance_amount_employee_id_foreign');
            // $table->foreign('employee_id', 'advance_amount_employee_id_foreign')
            //       ->references('emp_per_id')
            //       ->on('employee_personal_details')
            //       ->onDelete('cascade');
        });
    }
};
