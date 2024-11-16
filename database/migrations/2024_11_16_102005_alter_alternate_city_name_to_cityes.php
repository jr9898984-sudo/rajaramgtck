<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('cityes', function (Blueprint $table) {
            // Adding a nullable 'alternate_city_name' column as a string
            $table->string('alternate_city_name')->nullable(); 
        });
    }

 
    public function down(): void
    {
        Schema::table('cityes', function (Blueprint $table) {
            // Dropping the 'alternate_city_name' column
            $table->dropColumn('alternate_city_name');
        });
    }
};
