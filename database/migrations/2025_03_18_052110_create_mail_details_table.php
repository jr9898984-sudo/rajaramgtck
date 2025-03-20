<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mail_details', function (Blueprint $table) {
            $table->id('mail_id'); // Primary Key
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->boolean('is_active')->default(1);
            $table->string('subject');
            $table->json('sending_mail'); // JSON field for multiple sender emails
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_details');
    }
};
