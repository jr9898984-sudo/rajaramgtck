<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpWorkLocation extends Model
{
    use HasFactory;

    protected $table = 'emp_work_location';

    protected $primaryKey = 'emp_location_id';

    protected $fillable = [
        'emp_company_job_id',
        'employee_personal_id',
        'work_location',
        'working_location_code',
        'working_location_name',
        'working_state',
        'working_city',
        'working_zone',
        'statutory_location',
        'statutory_location_code',
        'statutory_location_name',
        'statutory_state',
        'statutory_city',
        'statutory_zone',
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
