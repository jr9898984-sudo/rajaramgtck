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
        Schema::table('advance_amount', function (Blueprint $table) {
            $table->string('advance_amount_paid')->after('advance_purpose');
            $table->date('advance_amount_date')->after('advance_amount_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advance_amount', function (Blueprint $table) {
            //
        });
    }
};
