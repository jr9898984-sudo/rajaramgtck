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
        Schema::table('cityes', function (Blueprint $table) {
            
            //
            if(!Schema::hasColumn('cityes','is_active')){
                $table->integer('is_active')->default(1); 
            }
        });   
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cityes', function (Blueprint $table) {
            //
        });
    }
};
