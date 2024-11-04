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
        Schema::create('trackers', function (Blueprint $table) {
            $table->id();
            $table->string('action'); // e.g., 'add', 'delete', 'update'
            $table->string('model'); // Model name, e.g., 'Company', 'Branch'
            $table->unsignedBigInteger('record_id'); // ID of the record in the respective table
            $table->unsignedBigInteger('user_id')->nullable(); // ID of the user performing the action
            $table->json('details')->nullable(); // Additional details (e.g., changed fields)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trackers');
    }
};
