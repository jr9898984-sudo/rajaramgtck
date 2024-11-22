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
        Schema::table('company_entity', function (Blueprint $table) {
            $table->dropColumn('director_name');
            $table->dropColumn('no_of_directors');
            $table->dropColumn('director_responsible_for_compliances');
            $table->dropColumn('director_names');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_entity', function (Blueprint $table) {
            //
        });
    }
};
