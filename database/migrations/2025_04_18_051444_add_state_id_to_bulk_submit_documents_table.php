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
        Schema::table('bulk_submit_documents', function (Blueprint $table) {
            $table->unsignedBigInteger('state_id')->nullable()->after('branch_id'); // Replace 'existing_column' with the column after which you want to add 'state_id'

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bulk_submit_documents', function (Blueprint $table) {
            $table->dropColumn('state_id');
        });
    }
};
