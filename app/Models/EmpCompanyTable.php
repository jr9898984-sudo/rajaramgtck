<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpCompanyTable extends Model
{
    use HasFactory;

    protected $table = 'emp_company_table';

    protected $primaryKey = 'emp_company_job_id';

    protected $fillable = [
        'employee_id',
        'employee_personal_id',
        'company_id',
        'company_entity_id',
        'company_branch_id',
        'branch_code',
        'is_active',
        'policy_group_id',
    ];
}
