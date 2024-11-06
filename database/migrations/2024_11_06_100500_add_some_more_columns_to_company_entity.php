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
        Schema::table('company_entity', function (Blueprint $table) {
            //
            $table->string('esic_number')->nullable();
            $table->string('pan_doc_path')->nullable();
            $table->string('gst_doc_path')->nullable();
            $table->string('esic_doc_path')->nullable();
            $table->string('pf_doc_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_entity', function (Blueprint $table) {
            //
        });
    }
};
