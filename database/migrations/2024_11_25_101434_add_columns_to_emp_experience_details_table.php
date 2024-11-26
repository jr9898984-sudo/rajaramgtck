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
        Schema::table('emp_experience_details', function (Blueprint $table) {
            $table->string('exp_doc_path')->nullable()->after('city_id'); // Add after city_id column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_experience_details', function (Blueprint $table) {
            // Drop the column when rolling back
        });
    }
};
