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
        Schema::table('new_notification_skilled_wages', function (Blueprint $table) {
            $table->unsignedBigInteger('state_id')->nullable()->after('new_notification_id'); // Adjust 'existing_column_name' to place the column appropriately

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('new_notification_skilled_wages', function (Blueprint $table) {
            //
        });
    }
};
