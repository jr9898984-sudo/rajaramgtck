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
        Schema::table('identity_information', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('emp_personal_details_id')->after('idef_id'); 

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('identity_information', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('emp_personal_details_id');
        });
    }
};
