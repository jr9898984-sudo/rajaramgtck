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
        Schema::table('child_labour', function (Blueprint $table) {
            //
            $table->string('branch_code')->nullable()->after('branch_entity_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('child_labour', function (Blueprint $table) {
            //
            $table->string('branch_code')->nullable()->after('branch_entity_id');

        });
    }
};
