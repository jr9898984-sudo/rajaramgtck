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
        Schema::table('company_branch', function (Blueprint $table) {
            $table->string('lwf_number')->nullable()->after('commencement_date');
            $table->string('lwf_doc_path')->nullable()->after('lwf_number');
            $table->string('pt_number')->nullable()->after('lwf_doc_path');
            $table->string('pt_doc_path')->nullable()->after('pt_number');
            $table->string('se_doc_path')->nullable()->after('pt_doc_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_branch', function (Blueprint $table) {
            //
        });
    }
};
