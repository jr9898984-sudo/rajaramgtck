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
        Schema::create('employee', function (Blueprint $table) {
            $table->increments('system_emp_id'); // Auto-incrementing primary key
            $table->integer('employee_id')->unique(); // Assuming this should be unique
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('full_name');
            $table->date('date_of_birth');
            $table->integer('age');
            $table->string('place_of_birth');
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('marital_status');
            $table->string('religion');
            $table->string('relationship');
            $table->string('spouse_name')->nullable(); // Assuming this is for Husband/Wife
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->string('title');
            $table->string('mobile_number');
            $table->string('aadhaar_name');
            $table->string('bank_name');
            $table->string('bank_account_number');
            $table->string('account_holder_name');
            $table->string('ifsc_code');
            $table->string('bank_branch_address');
            $table->string('nationality');
            $table->string('personal_email_id');
            $table->string('aadhaar_card_number');
            $table->string('pan_card_number');
            $table->enum('physically_disabled', ['No', 'Yes']); // Complete enum statement
            $table->string('educational_qualification');
            $table->enum('present_address', ['No', 'Yes']); // Corrected enum definition
            $table->string('postal_code_present_address');
            $table->string('state_present_address');
            $table->string('country_present_address');
            $table->string('permanent_address');
            $table->string('postal_code_permanent_address');
            $table->string('state_permanent_address');
            $table->string('country_permanent_address');
            $table->enum('international_worker', ['No', 'Yes']);
            $table->string('blood_group')->nullable(); // Nullable blood group
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee');
    }
};
