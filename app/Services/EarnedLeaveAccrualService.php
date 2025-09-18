<?php

namespace App\Services;

use App\Models\EarnedLeaveAccrualRule;

class EarnedLeaveAccrualService
{
    /**
     * Calculate earned leave based on rules for a policy and worked days.
     */
    public function calculate(int $policyId, int $workedDays): float
    {
        $rules = EarnedLeaveAccrualRule::where('company_leave_policy_id', $policyId)
            ->orderByDesc('min_working_days')
            ->get(['min_working_days', 'earned_leave']);

        foreach ($rules as $rule) {
            if ($workedDays >= $rule->min_working_days) {
                return (float) $rule->earned_leave;
            }
        }
        return 0.0;
    }
}
