<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('religions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->integer('is_active')->default(1);
            $table->timestamps();
        });
        
    }
    
    public function down()
    {
        Schema::dropIfExists('religions');
    }
    
};
