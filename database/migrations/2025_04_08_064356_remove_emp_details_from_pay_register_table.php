<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pay_register', function (Blueprint $table) {
            $table->dropColumn('emp_details');
        });
    }

    public function down(): void
    {
        Schema::table('pay_register', function (Blueprint $table) {
            $table->json('emp_details')->nullable(); // or ->text() depending on original type
        });
    }
};
