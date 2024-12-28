<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeContributionDetail extends Model
{
    use HasFactory;

    protected $table = 'employee_contribution_details';

    protected $primaryKey = 'contribution_id';

    protected $fillable = [
        'emp_company_job_id',
        'employee_personal_id',
        'pf_type',
        'current_pf_number',
        'uan_number',
        'esic_number',
        'is_member_of_pension_fund',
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
