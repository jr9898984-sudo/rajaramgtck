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
        Schema::table('bank_detail', function (Blueprint $table) {
            $table->string('bank_doc_image_path')->nullable()->after('ifsc_code'); // Adjust 'existing_column' as needed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_detail', function (Blueprint $table) {
            //
        });
    }
};
