<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EarnedLeaveAccrualRule extends Model
{
    use HasFactory;

    protected $table = 'earned_leave_accrual_rules';

    protected $fillable = [
        'company_leave_policy_id',
        'min_working_days',
        'earned_leave',
    ];

    public function policy()
    {
        return $this->belongsTo(CompanyLeavePolicy::class, 'company_leave_policy_id');
    }
}
