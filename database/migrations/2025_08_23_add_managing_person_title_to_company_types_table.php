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
        Schema::table('company_types', function (Blueprint $table) {
            $table->string('managing_person_title', 255)->nullable()->after('company_type_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_types', function (Blueprint $table) {
            $table->dropColumn('managing_person_title');
        });
    }
};
