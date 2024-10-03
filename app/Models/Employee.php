<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    // Specify the table name if it's not the plural form of the model name
    protected $table = 'employee';

    // Specify the primary key for the model
    protected $primaryKey = 'system_emp_id';

    // Indicate if the primary key is auto-incrementing (set to false if not auto-incrementing)
    public $incrementing = false; // Change this to true if system_emp_id is auto-incrementing

    // Specify the fillable fields for mass assignment
    protected $fillable = [
        'system_emp_id',        // Primary key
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
    ];
}
