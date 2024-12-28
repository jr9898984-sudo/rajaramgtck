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
        Schema::table('leave_policies', function (Blueprint $table) {
            Schema::table('leave_policies', function (Blueprint $table) {
                $table->integer('company_entity_id')->after('company_id'); // Add company_entity_id field
                $table->integer('branch_entity_id')->after('company_entity_id'); // Add branch_entity_id field
    
                // Foreign keys (optional)
             
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_policies', function (Blueprint $table) {
            //
        });
    }
};
