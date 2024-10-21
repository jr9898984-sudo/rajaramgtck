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
        'employment_type', // Include the employment type
        'employee_status',
        'emp_personal_details_id',
    ];

    // Specify hidden attributes (optional)
    protected $hidden = [
        // Add any attributes you want to hide from arrays or JSON
    ];
}
