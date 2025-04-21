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
        Schema::create('bulk_submit_documents', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('company_id')->nullable(); // Related to company
        $table->unsignedBigInteger('entity_id')->nullable();  // Related to company
        $table->unsignedBigInteger('branch_id')->nullable();  // Related to company
        $table->string('document_type')->nullable();          // Made nullable
        $table->string('document_file_path')->nullable();     // Made nullable
        $table->string('month_year')->nullable();             // Made nullable
        $table->integer('status')->nullable()->default(1);    // Made nullable with default
        $table->timestamps();
    });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulk_submit_documents');
    }
};
