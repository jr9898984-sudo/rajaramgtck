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
        Schema::table('company', function (Blueprint $table) {
            // Add unique index to prefix if not already present
            if (!Schema::hasColumn('company', 'prefix')) {
                $table->string('prefix', 4)->unique()->index()->after('company_address');
            } else {
                $table->unique('prefix');
                $table->index('prefix');
            }
            // Add indexes to state_id and city_id if columns exist
            if (Schema::hasColumn('company', 'state_id')) {
                $table->index('state_id');
            }
            if (Schema::hasColumn('company', 'city_id')) {
                $table->index('city_id');
            }
            // Add index to is_active (or status)
            if (Schema::hasColumn('company', 'is_active')) {
                $table->index('is_active');
            } elseif (Schema::hasColumn('company', 'status')) {
                $table->index('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company', function (Blueprint $table) {
            $table->dropUnique(['prefix']);
            $table->dropIndex(['prefix']);
            if (Schema::hasColumn('company', 'state_id')) {
                $table->dropIndex(['state_id']);
            }
            if (Schema::hasColumn('company', 'city_id')) {
                $table->dropIndex(['city_id']);
            }
            if (Schema::hasColumn('company', 'is_active')) {
                $table->dropIndex(['is_active']);
            } elseif (Schema::hasColumn('company', 'status')) {
                $table->dropIndex(['status']);
            }
        });
    }
};
