<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLeaveBalance extends Model
{
    use HasFactory;

    protected $table = 'employee_leave_balances';

    protected $fillable = [
        'employee_personal_id',
        'company_leave_policy_id',
        'year',
        'month',
        'balance',
        'credited_on',
    ];

    public function employee()
    {
        return $this->belongsTo(EmpCompanyTable::class, 'employee_personal_id', 'employee_personal_id');
    }

    public function policy()
    {
        return $this->belongsTo(CompanyLeavePolicy::class, 'company_leave_policy_id');
    }
}
