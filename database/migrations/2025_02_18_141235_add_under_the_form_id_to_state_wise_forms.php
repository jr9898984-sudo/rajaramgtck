<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('state_wise_forms', function (Blueprint $table) {
            $table->unsignedBigInteger('under_the_form_id')->nullable()->after('state_id');
        });
    }

    public function down(): void
    {
        Schema::table('state_wise_forms', function (Blueprint $table) {
            $table->dropColumn('under_the_form_id');
        });
    }
};
