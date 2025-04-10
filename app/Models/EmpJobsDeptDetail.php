<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpJobsDeptDetail extends Model
{
    use HasFactory;

    protected $table = 'emp_jobs_dept_detail';

    protected $primaryKey = 'emp_jobs_dept_id';

    protected $fillable = [
        'emp_company_job_id',
        'employee_personal_id',
        'department',
        'grade',
        'band',
        'designation',
        'business_unit',
        'reporting_manager_name',
        'employment_type',
        'entity_date_of_joining',
        'group_date_of_joining',
        'position_start_date',
        'position_end_date',
        'shift_start_time',
        'shift_end_time',
        'total_break_hours',
        'esi_no',
        'pf_no',
        'is_active',
    ];

    // Define relationships
    public function companyJob()
    {
        return $this->belongsTo(EmpCompanyJob::class, 'emp_company_job_id', 'emp_company_job_id');
    }

    public function personalDetails()
    {
        return $this->belongsTo(EmployeePersonalDetail::class, 'employee_personal_id', 'emp_per_id');
    }
}
