<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('master_holidays', function (Blueprint $table) {
            $table->dropForeign(['state_id']); // Drop foreign key constraint
        });
    }

    public function down()
    {
        Schema::table('master_holidays', function (Blueprint $table) {
            $table->foreign('state_id')
                  ->references('id')
                  ->on('states')
                  ->onDelete('cascade'); // Re-add foreign key if rollback is needed
        });
    }
};

