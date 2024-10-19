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
        Schema::create('emp_contact_info', function (Blueprint $table) {
            $table->bigIncrements('con_id'); // Primary key as con_id
            // $table->unsignedInteger('emp_personal_details_id')->after('contact_id'); // Add the new column
 
            $table->string('mobile_number')->nullable(); // Mobile Number
            $table->string('alternate_mobile_number')->nullable(); // Alternate Mobile Number
            $table->string('official_email')->unique(); // Official Email id
            $table->string('personal_email')->nullable(); // Personal Email id
            $table->string('work_phone_number')->nullable(); // Work Phone number
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_contact_info');
    }
};
