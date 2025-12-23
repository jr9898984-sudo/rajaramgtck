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
        $columns = [
            'FINES_OFFENCE_DESCRIPTION' => 'string',
            'FINES_OFFENCE_DATE'        => 'date',
            'FINES_IMPOSED_DATE'        => 'date',
            'FINES_REALISED_DATE'       => 'date',
            'DAMAGE_OFFENCE_DESCRIPTION'=> 'string',
            'DAMAGE_OFFENCE_DATE'       => 'date',
            'DAMAGE_IMPOSED_DATE'       => 'date',
            'DAMAGE_REALISED_DATE'      => 'date',
        ];

        $tableName = 'sub_pay_reg';

        foreach ($columns as $column => $type) {
            $existingColumns = DB::getSchemaBuilder()->getColumnListing($tableName);

            // Check if column exists (case-insensitive)
            $found = null;
            foreach ($existingColumns as $existing) {
                if (strcasecmp($existing, $column) === 0) {
                    $found = $existing;
                    break;
                }
            }

            if ($found) {
                // If column exists but not uppercase, rename it
                if ($found !== $column) {
                    Schema::table($tableName, function (Blueprint $table) use ($found, $column) {
                        $table->renameColumn($found, $column);
                    });
                }
            } else {
                // If column doesn't exist, add it
                Schema::table($tableName, function (Blueprint $table) use ($column, $type) {
                    $table->$type($column)->nullable();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = [
            'FINES_OFFENCE_DESCRIPTION',
            'FINES_OFFENCE_DATE',
            'FINES_IMPOSED_DATE',
            'FINES_REALISED_DATE',
            'DAMAGE_OFFENCE_DESCRIPTION',
            'DAMAGE_OFFENCE_DATE',
            'DAMAGE_IMPOSED_DATE',
            'DAMAGE_REALISED_DATE',
        ];

        Schema::table('sub_pay_reg', function (Blueprint $table) use ($columns) {
            foreach ($columns as $column) {
                if (Schema::hasColumn('sub_pay_reg', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
