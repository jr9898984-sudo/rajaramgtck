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
        // Check if the 'under_the_form_id' column exists before dropping it
        if (Schema::hasColumn('state_wise_forms', 'under_the_form_id')) {
            Schema::table('state_wise_forms', function (Blueprint $table) {
                $table->dropColumn('under_the_form_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-add the column if it doesn't already exist
        if (!Schema::hasColumn('state_wise_forms', 'under_the_form_id')) {
            Schema::table('state_wise_forms', function (Blueprint $table) {
                $table->unsignedBigInteger('under_the_form_id')->nullable()->after('state_id');
            });
        }
    }
};
