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
        Schema::create('calendar_data', function (Blueprint $table) {
            $table->id();
            $table->text('name_of_act');
            $table->string('type_of_act')->default('');
            $table->string('description');
            $table->string('form_name_number');
            $table->integer('stateId');
            $table->string('activity_type');
            $table->enum('frequency',['Monthly','Half Yearly','Quarterly','Annually']);
            $table->string('period');
            $table->date('due_date');
            $table->string('applicability');
            $table->string('payment_mode');
            $table->string('type');
            $table->text('remarks');
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_data');
    }
};
