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
            $table->increments('system_emp_id')->nullable(); // Auto-incrementing primary key
            $table->integer('employee_id')->unique()->nullable(); // Assuming this should be unique
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('full_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->integer('age')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('religion')->nullable();
            $table->string('relationship')->nullable();
            $table->string('spouse_name')->nullable(); // Assuming this is for Husband/Wife
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            $table->string('title')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('aadhaar_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('account_holder_name')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('bank_branch_address')->nullable();
            $table->string('nationality')->nullable();
            $table->string('personal_email_id')->nullable();
            $table->string('aadhaar_card_number')->nullable();
            $table->string('pan_card_number')->nullable();
            $table->enum('physically_disabled', ['No', 'Yes'])->nullable(); // Complete enum statement
            $table->string('educational_qualification')->nullable();
            $table->enum('present_address', ['No', 'Yes'])->nullable(); // Corrected enum definition
            $table->string('postal_code_present_address')->nullable();
            $table->string('state_present_address')->nullable();
            $table->string('country_present_address')->nullable();
            $table->string('permanent_address')->nullable();
            $table->string('postal_code_permanent_address')->nullable();
            $table->string('state_permanent_address')->nullable();
            $table->string('country_permanent_address')->nullable();
            $table->enum('international_worker', ['No', 'Yes'])->nullable();
            $table->string('blood_group')->nullable(); // Nullable blood group
            
            // Additional fields from your previous employee structure
            $table->date('group_date_of_joining')->nullable();
            $table->date('entity_date_of_joining')->nullable();
            $table->enum('employment_type', ['Full Time', 'FTC', 'Offroll', 'Consultant'])->nullable();
            $table->enum('employee_status', ['Active', 'Inactive'])->nullable();
            $table->date('date_of_resignation')->nullable();
            $table->date('last_working_day')->nullable();
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->string('entity_name')->nullable();
            $table->string('business_unit')->nullable();
            $table->string('department')->nullable();
            $table->string('sub_department')->nullable();
            $table->string('function')->nullable();
            $table->string('sub_function')->nullable();
            $table->string('zone')->nullable();
            $table->string('grade')->nullable();
            $table->string('band')->nullable();
            $table->string('designation')->nullable();
            $table->string('category')->nullable();
            $table->string('role')->nullable();
            $table->string('reporting_manager_name')->nullable();
            $table->string('reporting_manager_email')->nullable();
            $table->string('hrbp_name')->nullable();
            $table->string('hrbp_email')->nullable();
            $table->string('work_state')->nullable();
            $table->string('work_city')->nullable();
            $table->string('work_location_code')->nullable();
            $table->string('work_location_name')->nullable();
            $table->string('statutory_state')->nullable();
            $table->string('statutory_city')->nullable();
            $table->string('statutory_location_code')->nullable();
            $table->string('statutory_location_name')->nullable();
            $table->date('probation_confirmed_date')->nullable();
            $table->integer('notice_period_days')->nullable();
            $table->boolean('experience')->default(false);
            $table->integer('current_experience')->nullable();
            $table->integer('total_experience')->nullable();
            $table->string('current_company_pf_number')->nullable();
            $table->boolean('pf_member')->default(false);
            $table->string('uan_number')->nullable();
            $table->string('pf_type')->nullable();
            $table->boolean('uan_linked')->default(false);
            $table->boolean('pension_fund_member')->default(false);
            $table->boolean('esic_member')->default(false);
            $table->string('esi_number')->nullable();
            $table->boolean('esic_linked')->default(false);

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
