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
        Schema::create('field_for_empy_form', function (Blueprint $table) {
           
            $table->increments('f_emp_id'); 
            $table->integer('form_id')->unique();
            $table->string('field_name')->nullable();
            $table->string('input_type')->nullable(); 
            $table->string('is_validation')->nullable(); 
            $table->integer('is_active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_for_empy_form');
    }
};
