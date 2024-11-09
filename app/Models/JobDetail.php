<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobDetail extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional if it follows Laravel's conventions)
    protected $table = 'job_detail';

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'job_id';

    // Disable timestamps if not needed (optional)
    public $timestamps = true;

    // Specify fillable attributes
    protected $fillable = [
        'emp_personal_details_id',
        'company_entity_name',
        'business_unit',
        'department',
        'sub_department',
        'function',
        'sub_function',
        'zone',
        'grade',
        'brand',
        'designation',
        'reporting_manager_name',
        'work_location',
        'statutory_state',
        'statutory_city',
        'statutory_location_code',
        'statutory_location_name',
        'employment_type',
        'employee_status',
        'created_at',
        'updated_at',
        'years_of_experience',
        'employee_id',
        'group_date_of_joining',
        'international_worker',
        'education_qualification',
        'entity_date_of_joining',
        'working_location_code',
        'working_location_name',
        'working_state',
        'working_city',
        'working_zone',
        'statutory_zone',
        'start_date',
        'end_date',
        'pf_type',
        'uan_linked',
        'esic_number',
        'date_of_resignation',
        'date_of_last_working_day',
        'reason_for_resignation',
        'pension_fund',

    ];

    // Specify hidden attributes (optional)
    protected $hidden = [
        // Add any attributes you want to hide from arrays or JSON
    ];
}
