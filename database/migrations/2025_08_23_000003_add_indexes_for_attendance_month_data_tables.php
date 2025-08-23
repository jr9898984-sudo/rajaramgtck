<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add indexes if not already present
        Schema::table('monthly_attendance_records', function (Blueprint $table) {
            $table->index('monthly_start_date', 'idx_monthly_start_date');
            $table->index('branch_entity_id', 'idx_branch_entity_id');
            $table->index('is_active', 'idx_is_active');
        });

    }

    public function down(): void
    {
        Schema::table('monthly_attendance_records', function (Blueprint $table) {
            $table->dropIndex('idx_monthly_start_date');
            $table->dropIndex('idx_branch_entity_id');
            $table->dropIndex('idx_is_active');
        });
       
    }
};
