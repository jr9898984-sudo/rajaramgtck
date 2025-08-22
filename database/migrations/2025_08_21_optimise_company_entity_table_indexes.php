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
        $connection = Schema::getConnection();
        $tableName = $connection->getTablePrefix() . 'company_entity';
        $indexes = [];
        $indexRows = $connection->select("SHOW INDEX FROM `{$tableName}`");
        foreach ($indexRows as $row) {
            $indexes[] = $row->Key_name;
        }

        Schema::table('company_entity', function (Blueprint $table) use ($indexes) {
            if (!in_array('company_entity_company_id_index', $indexes)) {
                $table->index('company_id');
            }
            if (!in_array('company_entity_is_active_index', $indexes)) {
                $table->index('is_active');
            }
            if (!in_array('company_entity_entity_state_id_index', $indexes)) {
                $table->index('entity_state_id');
            }
            if (!in_array('company_entity_entity_city_id_index', $indexes)) {
                $table->index('entity_city_id');
            }
            if (!in_array('company_entity_entity_type_id_index', $indexes)) {
                $table->index('entity_type_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_entity', function (Blueprint $table) {
            $table->dropIndex(['company_id']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['entity_state_id']);
            $table->dropIndex(['entity_city_id']);
            $table->dropIndex(['entity_type_id']);
        });
    }
};
