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
        Schema::table('identity_information', function (Blueprint $table) {
            //
            $table->string('adhar_image_path')->nullable()->after('pdf_image_path'); // Adjust 'existing_column' as needed

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('identity_information', function (Blueprint $table) {
            //
        });
    }
};
