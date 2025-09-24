<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = DB::getDatabaseName();
        $key = "Tables_in_{$dbName}";

        foreach ($tables as $table) {
            $tableName = $table->$key;

            $createdExists = DB::select("SHOW COLUMNS FROM `$tableName` LIKE 'created_at'");
            $updatedExists = DB::select("SHOW COLUMNS FROM `$tableName` LIKE 'updated_at'");

            if (!$createdExists || !$updatedExists) {
                Schema::table($tableName, function (Blueprint $table) use ($createdExists, $updatedExists) {
                    if (!$createdExists) {
                        $table->timestamp('created_at')
                              ->useCurrent(); // default CURRENT_TIMESTAMP
                    }
                    if (!$updatedExists) {
                        $table->timestamp('updated_at')
                              ->useCurrent()                // default CURRENT_TIMESTAMP
                              ->useCurrentOnUpdate();       // auto update on update
                    }
                });
            }
        }
    }

    public function down(): void
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = DB::getDatabaseName();
        $key = "Tables_in_{$dbName}"; 

        foreach ($tables as $table) {
            $tableName = $table->$key;

            Schema::table($tableName, function (Blueprint $table) {
                if (Schema::hasColumn($table->getTable(), 'created_at')) {
                    $table->dropColumn('created_at');
                }
                if (Schema::hasColumn($table->getTable(), 'updated_at')) {
                    $table->dropColumn('updated_at');
                }
            });
        }
    }
};
