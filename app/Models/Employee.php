<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    // Specify the table name if it doesn't follow the convention
    protected $table = 'employee';

    // Specify the primary key if it is not 'id'
    protected $primaryKey = 'system_emp_id';

    // The attributes that are mass assignable
    protected $fillable = [
        'employee_id',
        'first_name',
        'middle_name',
        'last_name',
        'full_name',
        'date_of_birth',
        'age',
        'place_of_birth',
        'father_name',
        'mother_name',
        'marital_status',
        'religion',
        'relationship',
        'spouse_name',
        'gender',
        'title',
        'mobile_number',
        'aadhaar_name',
        'bank_name',
        'bank_account_number',
        'account_holder_name',
        'ifsc_code',
        'bank_branch_address',
        'nationality',
        'personal_email_id',
        'aadhaar_card_number',
        'pan_card_number',
        'physically_disabled',
        'educational_qualification',
        'present_address',
        'postal_code_present_address',
        'state_present_address',
        'country_present_address',
        'permanent_address',
        'postal_code_permanent_address',
        'state_permanent_address',
        'country_permanent_address',
        'international_worker',
        'blood_group',
        'group_date_of_joining',
        'entity_date_of_joining',
        'employment_type',
        'employee_status',
        'date_of_resignation',
        'last_working_day',
        'contract_start_date',
        'contract_end_date',
        'entity_name',
        'business_unit',
        'department',
        'sub_department',
        'function',
        'sub_function',
        'zone',
        'grade',
        'band',
        'designation',
        'category',
        'role',
        'reporting_manager_name',
        'reporting_manager_email',
        'hrbp_name',
        'hrbp_email',
        'work_state',
        'work_city',
        'work_location_code',
        'work_location_name',
        'statutory_state',
        'statutory_city',
        'statutory_location_code',
        'statutory_location_name',
        'probation_confirmed_date',
        'notice_period_days',
        'experience',
        'current_experience',
        'total_experience',
        'current_company_pf_number',
        'pf_member',
        'uan_number',
        'pf_type',
        'uan_linked',
        'pension_fund_member',
        'esic_member',
        'esi_number',
        'esic_linked',
    ];

    // Optionally, you can define casting for specific fields
    protected $casts = [
        'date_of_birth' => 'date',
        'group_date_of_joining' => 'date',
        'entity_date_of_joining' => 'date',
        'date_of_resignation' => 'date',
        'last_working_day' => 'date',
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'probation_confirmed_date' => 'date',
        'experience' => 'boolean',
        'pf_member' => 'boolean',
        'uan_linked' => 'boolean',
        'pension_fund_member' => 'boolean',
        'esic_member' => 'boolean',
        'esic_linked' => 'boolean',
    ];
}
