<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('emp_contact_info', function (Blueprint $table) {
            $table->dropColumn('official_email');
        });
    }

    public function down()
    {
        Schema::table('emp_contact_info', function (Blueprint $table) {
            $table->string('official_email')->nullable();
        });
    }
};
