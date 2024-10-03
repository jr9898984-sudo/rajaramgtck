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
            
            // Additional fields from your previous employee structure
            $table->date('group_date_of_joining');
            $table->date('entity_date_of_joining');
            $table->enum('employment_type', ['Full Time', 'FTC', 'Offroll', 'Consultant']);
            $table->enum('employee_status', ['Active', 'Inactive']);
            $table->date('date_of_resignation')->nullable();
            $table->date('last_working_day')->nullable();
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->string('entity_name');
            $table->string('business_unit');
            $table->string('department');
            $table->string('sub_department')->nullable();
            $table->string('function')->nullable();
            $table->string('sub_function')->nullable();
            $table->string('zone');
            $table->string('grade');
            $table->string('band');
            $table->string('designation');
            $table->string('category')->nullable();
            $table->string('role')->nullable();
            $table->string('reporting_manager_name');
            $table->string('reporting_manager_email')->nullable();
            $table->string('hrbp_name')->nullable();
            $table->string('hrbp_email')->nullable();
            $table->string('work_state');
            $table->string('work_city');
            $table->string('work_location_code');
            $table->string('work_location_name');
            $table->string('statutory_state');
            $table->string('statutory_city');
            $table->string('statutory_location_code');
            $table->string('statutory_location_name');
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
