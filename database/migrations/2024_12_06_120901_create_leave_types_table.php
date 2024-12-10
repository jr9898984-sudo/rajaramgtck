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
        Schema::create('leave_types', function (Blueprint $table) {
           
            $table->id('leavetype_id'); // Primary key
            $table->integer('company_id'); // No foreign key constraint
            $table->integer('company_entity_id'); // No foreign key constraint
            $table->integer('branch_entity_id'); // No foreign key constraint
            $table->string('leave_type_names', 50); 
            $table->integer('is_active')->default(1);
            $table->timestamps(); 

           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
