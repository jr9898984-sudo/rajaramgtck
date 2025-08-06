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
        Schema::create('pdf_registrations', function (Blueprint $table) {
            $table->bigIncrements('pdf_registration_id'); // custom primary key
            $table->unsignedBigInteger('barchind_id');
            $table->string('formtype');
            $table->text('registered_url');
            $table->unsignedBigInteger('state_id');
            $table->date('formdate');
            $table->date('todate');
            $table->boolean('is_active')->default(1); // Active status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdf_registrations');
    }
};
