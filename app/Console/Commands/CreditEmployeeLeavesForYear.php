<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use App\Models\EmpCompanyTable;
use App\Models\PolicyGroup;
use App\Models\PolicyGroupLeaveType;
use App\Models\CompanyLeavePolicy;
use App\Models\EarnedLeaveAccrualRule;
use App\Models\EmployeeLeaveBalance;
use Illuminate\Support\Facades\DB;

class CreditEmployeeLeavesForYear extends Command
{
    protected $signature = 'leaves:credit-year';
    protected $description = 'Credit leaves for all months this year for employees based on date of joining';

    public function handle()
    {
        $today = Carbon::today();
        $year = $today->year;
        $month = $today->month;

        $this->info("Running leave credit for all months in {$year} up to {$month}");

        $employees = EmpCompanyTable::where('is_active', 1)
        
        ->get();

        foreach ($employees as $employee) {
            $policyGroupId = $employee->policy_group_id;
            if (!$policyGroupId) continue;

            $policyGroup = PolicyGroup::with('leaveTypes.companyLeavePolicy.earnedAccrualRules')->find($policyGroupId);
            if (!$policyGroup) continue;

            // Get date of joining from emp_jobs_dept_detail
            $doj = DB::table('emp_jobs_dept_detail')
                ->where('employee_personal_id', $employee->employee_personal_id)
                ->value('entity_date_of_joining');
                $this->info("Employee #{$employee->employee_personal_id} DOJ: {$doj}");
            if (!$doj) continue;
            $doj = Carbon::parse($doj);

            // Only credit from joining month/year
            $startMonth = $doj->year == $year ? $doj->month : 1;
            for ($m = $startMonth; $m <= $month; $m++) {
                foreach ($policyGroup->leaveTypes as $groupLeaveType) {
                    $policy = $groupLeaveType->companyLeavePolicy;
                    if (!$policy) continue;

                    // Check if attendance exists for this employee/month/year
                    $attendanceExists = DB::table('daily_attendance_register')
                        ->where('employee_id', $employee->employee_personal_id)
                        ->whereMonth('attendance_date', $m)
                        ->whereYear('attendance_date', $year)
                        ->exists();
                    if (!$attendanceExists) {
                        $this->info("No attendance for Employee #{$employee->employee_personal_id} in {$m}/{$year}, skipping.");
                        continue;
                    }

                    // Check if leave balance already exists for this month/policy/employee
                    $alreadyCredited = EmployeeLeaveBalance::where([
                        ['employee_personal_id', '=', $employee->employee_personal_id],
                        ['company_leave_policy_id', '=', $policy->id],
                        ['year', '=', $year],
                        ['month', '=', $policy->leave_credit_timing === 'monthly' ? $m : null],
                    ])->exists();
                    if ($alreadyCredited) {
                        $this->info("Leave already credited for Employee #{$employee->employee_personal_id} Policy #{$policy->id} Month {$m}, skipping.");
                        continue;
                    }

                    $leaveToCredit = 0;
                    if ($policy->leave_credit_timing === 'monthly') {
                        $leaveToCredit = $policy->total_leave / 12;
                    } elseif ($policy->leave_credit_timing === 'yearly') {
                        if ($m == 1) {
                            $leaveToCredit = $policy->total_leave;
                        }
                    }

                    // Handle earned leave accrual rules
                    if ($policy->earnedAccrualRules && $policy->earnedAccrualRules->count()) {
                        $rules = collect($policy->earnedAccrualRules)->sortByDesc('min_working_days');
                        foreach ($rules as $rule) {
                            if ($this->checkWorkDays($employee, $rule->min_working_days, $year, $m)) {
                                $leaveToCredit = $rule->earned_leave;
                                break;
                            } else {
                                $leaveToCredit = 0;
                            }
                        }
                    }

                    if ($leaveToCredit <= 0) continue;

                    $balance = new EmployeeLeaveBalance([
                        'employee_personal_id' => $employee->employee_personal_id,
                        'company_leave_policy_id' => $policy->id,
                        'year' => $year,
                        'month' => $policy->leave_credit_timing === 'monthly' ? $m : null,
                        'balance' => $leaveToCredit,
                        'credited_on' => now(),
                    ]);
                    $balance->save();

                    $this->info("Credited {$leaveToCredit} leave(s) to Employee #{$employee->employee_personal_id} for Policy #{$policy->id} for month {$m}");
                }
            }
        }

        $this->info("Yearly leave credit job completed.");
    }

    private function checkWorkDays($employee, $requiredDays, $year, $month)
    {
        $workingDays = DB::table('daily_attendance_register')
            ->where('employee_id', $employee->employee_personal_id)
            ->where('attendance_status', 'p')
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->count();
            $this->info("Employee #{$employee->employee_personal_id} has {$workingDays} working days in {$month}/{$year}, requires {$requiredDays}");
        return $workingDays >= $requiredDays;
    }
}
