<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLeavePolicy extends Model
{
    use HasFactory;

    protected $table = 'employee_leave_policies';

    protected $fillable = [
        'employee_id',
        'company_leave_policy_id',
        'effective_from',
        'effective_to',
        'assigned_by',
        'remarks',
    ];

    public function employee()
    {
        return $this->belongsTo(EmpCompanyTable::class, 'employee_id', 'employee_personal_id');
    }

    public function leavePolicy()
    {
        return $this->belongsTo(CompanyLeavePolicy::class, 'company_leave_policy_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
