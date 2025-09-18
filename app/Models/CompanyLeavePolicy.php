<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyLeavePolicy extends Model
{
    use HasFactory;

    protected $table = 'company_leave_policies';

    protected $fillable = [
        'branch_id',
        'leave_type_id',
        'working_days',
        'credit_method',
        'leave_credit_timing',
        'credit_for_new_joiner',
        'min_service_days',
        'min_service_months',
        'probation_excluded',
        'total_leave',
        'casual_sick_per_month',
        'carry_forward',
        'carry_forward_limit',
    ];

    protected $casts = [
        'probation_excluded' => 'boolean',
        'carry_forward' => 'boolean',
        'total_leave' => 'decimal:2',
        'casual_sick_per_month' => 'decimal:2',
        'carry_forward_limit' => 'decimal:2',
        'working_days' => 'integer',
    ];

    public function branch()
    {
        return $this->belongsTo(CompanyBranch::class, 'branch_id', 'branch_entity_id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    public function earnedAccrualRules()
    {
        return $this->hasMany(EarnedLeaveAccrualRule::class, 'company_leave_policy_id');
    }

    public function specialRules()
    {
        return $this->hasMany(SpecialLeaveRule::class, 'company_leave_policy_id');
    }
}
