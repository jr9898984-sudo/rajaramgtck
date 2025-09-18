<?php

namespace App\Services;

use App\Models\LeavePolicy;
use App\Models\MonthlyAttendanceRecord;
use App\Models\EmpCompanyTable;

class LeavePolicyService
{
    /**
     * Calculate leave eligibility for an employee for a given month.
     */
    public function calculateLeaveForEmployee($employeeId, $month, $year)
    {
        // Get employee's branch and working days
        $emp = EmpCompanyTable::where('employee_id', $employeeId)->first();
        if (!$emp) return null;

        $policy = LeavePolicy::where('branch_id', $emp->company_branch_id)
            ->where('working_days', $emp->working_days ?? 6) // default to 6 if not set
            ->first();
        if (!$policy) return null;

        // Get attendance for the month
        $attendance = MonthlyAttendanceRecord::where('employee_id', $employeeId)
            ->whereYear('monthly_start_date', $year)
            ->whereMonth('monthly_start_date', $month)
            ->first();
        $workedDays = $attendance->no_of_payable_days ?? 0;

        // Calculate earned leave
            $earnedLeave = 0;
            // Use dynamic earned leave rules if available
            $rules = [];
            if (!empty($policy->earned_leave_rules)) {
                $rules = json_decode($policy->earned_leave_rules, true);
            }
            if (is_array($rules) && count($rules)) {
                // Sort rules by min_days descending for correct matching
                usort($rules, function($a, $b) {
                    return ($b['min_days'] ?? 0) <=> ($a['min_days'] ?? 0);
                });
                foreach ($rules as $rule) {
                    if ($workedDays >= ($rule['min_days'] ?? 0)) {
                        $earnedLeave = $rule['earned_leave'] ?? 0;
                        break;
                    }
                }
            } else {
                // Fallback to legacy logic if no rules
                if ($workedDays >= 20) {
                    $earnedLeave = $policy->earned_leave_for_20;
                } elseif ($workedDays >= $policy->min_days_for_earned) {
                    $earnedLeave = $policy->earned_leave_for_15;
                }
            }

        // Casual/Sick leave
        $casualSickLeave = $policy->casual_sick_per_month;

        // Credit method
        $creditMethod = $policy->credit_method;

        // Calculate carry forward leave
        $carryForwardLeave = 0;
        if (!empty($policy->carry_forward) && $policy->carry_forward) {
            // Example: get previous year's unused leave (implement actual logic as needed)
            $previousUnusedLeave = 0; // Fetch from DB or calculation
            $limit = $policy->carry_forward_limit ?? 0;
            $carryForwardLeave = min($previousUnusedLeave, $limit);
        }

        return [
            'employee_id' => $employeeId,
            'branch_id' => $emp->company_branch_id,
            'month' => $month,
            'year' => $year,
            'worked_days' => $workedDays,
            'earned_leave' => $earnedLeave,
            'casual_sick_leave' => $casualSickLeave,
            'credit_method' => $creditMethod,
            'leave_type' => $policy->leave_type,
            'carry_forward_leave' => $carryForwardLeave,
        ];
    }
}
