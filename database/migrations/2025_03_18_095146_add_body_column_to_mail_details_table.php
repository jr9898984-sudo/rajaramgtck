<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mail_details', function (Blueprint $table) {
            $table->longText('body')->nullable()->after('subject'); // Adjust position if needed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mail_details', function (Blueprint $table) {
            $table->dropColumn('body');
        });
    }
};
