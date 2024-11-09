<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpJobDetail extends Model
{
    use HasFactory;

    protected $table = 'emp_job_detail'; // Table name
    protected $primaryKey = 'job_id'; // Primary key

    public $timestamps = true; // Use timestamps for created_at and updated_at

    protected $fillable = [
        // Add your fillable fields here...
        'emp_personal_details_id',
        'employee_id',
        'company_id',
        'company_entity_id',
        'company_branch_id',
        'department',
        'grade',
        'band',
        'designation',
        'reporting_manager_name',
        'work_location',
        'employment_type',
        'employee_status',
        'years_of_experience',
        'group_date_of_joining',
        'international_worker',
        'education_qualification',
        'entity_date_of_joining',
        'working_location_code',
        'working_location_name',
        'working_state',
        'working_city',
        'working_zone',
        'statutory_state',
        'statutory_city',
        'statutory_location_code',
        'statutory_location_name',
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
        'business_unit',
        'pf_number',
        'uan_number',
        'is_active' // Ensure this is included in the fillable array
    ];

    protected static function boot()
    {
        parent::boot();

        // Set 'is_active' to 1 by default when creating a new record
        static::creating(function ($model) {
            if ($model->is_active === null) {
                $model->is_active = 1; // Default value of 1 for active
            }
        });
    }

    public function personalDetails()
    {
        return $this->belongsTo(EmpPersonalDetail::class, 'employee_id');
    }

    // Additional relationships can be defined as needed
}
