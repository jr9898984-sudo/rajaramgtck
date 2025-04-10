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
        Schema::table('emp_contact_info', function (Blueprint $table) {
            $table->string('official_email')->nullable()->after('alternate_mobile_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_contact_info', function (Blueprint $table) {
            $table->dropColumn('official_email');
        });
    }
};
