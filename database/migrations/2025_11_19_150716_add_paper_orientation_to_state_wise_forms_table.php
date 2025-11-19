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
        Schema::table('state_wise_forms', function (Blueprint $table) {
            $table->string('paper_size')->after('bulkss3pdfsave_functions')->nullable();
            $table->string('orientation')->after('paper_size')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('state_wise_forms', function (Blueprint $table) {
            $table->dropColumn('paper_size');
            $table->dropColumn('orientation');
        });
    }
};
