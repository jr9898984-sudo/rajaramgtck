<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactDetailTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('contact_detail', function (Blueprint $table) {
            $table->increments('contact_id'); // Auto-incrementing primary key
            $table->string('mobile_number')->nullable(); // Mobile number
            $table->string('alternate_mobile_number')->nullable(); // Alternate mobile number
            $table->string('official_email_id')->nullable(); // Official email ID
            $table->string('personal_email_id')->nullable(); // Personal email ID
            $table->string('work_phone_number')->nullable(); // Work phone number
            $table->timestamps(); // Automatically managed created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('contact_detail');
    }
}
