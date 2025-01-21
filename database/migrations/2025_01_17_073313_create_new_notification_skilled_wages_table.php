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
        Schema::create('new_notification_skilled_wages', function (Blueprint $table) {
            $table->id('new_notification_id');
            $table->date('notification_date');
            $table->bigInteger('highly_skilled');
            $table->bigInteger('skilled');
            $table->bigInteger('semi_skilled');
            $table->bigInteger('unskilled');
            $table->integer('is_active')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_notification_skilled_wages');
    }
};
