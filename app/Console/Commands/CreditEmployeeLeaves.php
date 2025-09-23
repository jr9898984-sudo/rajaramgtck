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

class CreditEmployeeLeaves extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leaves:credit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();
        $year = $today->year;
        $month = $today->month;

        $this->info("Running leave credit for {$today->toDateString()}");

        // Get all active employees
        $employees = EmpCompanyTable::where('is_active', 1)->get();

        foreach ($employees as $employee) {
            $policyGroupId = $employee->policy_group_id;
            if (!$policyGroupId)
                continue;

            $policyGroup = PolicyGroup::with('leaveTypes.companyLeavePolicy.earnedAccrualRules')->find($policyGroupId);
            if (!$policyGroup)
                continue;

            foreach ($policyGroup->leaveTypes as $groupLeaveType) {
                $policy = $groupLeaveType->companyLeavePolicy;
                if (!$policy)
                    continue;

                // Check if attendance exists for this employee/month/year
                $attendanceExists = \DB::table('daily_attendance_register')
                    ->where('employee_id', $employee->employee_personal_id)
                    ->whereMonth('attendance_date', $month)
                    ->whereYear('attendance_date', $year)
                    ->exists();
                if (!$attendanceExists) {
                    $this->info("No attendance for Employee #{$employee->employee_personal_id} in {$month}/{$year}, skipping.");
                    continue;
                }

                // Check if leave balance already exists for this month/policy/employee
                $alreadyCredited = EmployeeLeaveBalance::where([
                    ['employee_personal_id', '=', $employee->employee_personal_id],
                    ['company_leave_policy_id', '=', $policy->id],
                    ['year', '=', $year],
                    ['month', '=', $policy->leave_credit_timing === 'monthly' ? $month : null],
                ])->exists();
                if ($alreadyCredited) {
                    $this->info("Leave already credited for Employee #{$employee->employee_personal_id} Policy #{$policy->id} Month {$month}, skipping.");
                    continue;
                }

                $leaveToCredit = 0;

                // Credit based on timing
                if ($policy->leave_credit_timing === 'monthly') {
                    $leaveToCredit = $policy->total_leave / 12;
                } elseif ($policy->leave_credit_timing === 'yearly') {
                    if ($today->month == 1 && $today->day == 1) {
                        $leaveToCredit = $policy->total_leave;
                    }
                }

                // Handle earned leave accrual rules
                if ($policy->earnedAccrualRules && $policy->earnedAccrualRules->count()) {
                    $rules = collect($policy->earnedAccrualRules)->sortByDesc('min_working_days');
                    foreach ($rules as $rule) {
                        if ($this->checkWorkDays($employee, $rule->min_working_days)) {
                            $leaveToCredit = $rule->earned_leave;
                            break;
                        } else {
                            $leaveToCredit = 0;
                        }
                    }
                }

                if ($leaveToCredit <= 0)
                    continue;

                $balance = new EmployeeLeaveBalance([
                    'employee_personal_id' => $employee->employee_personal_id,
                    'company_leave_policy_id' => $policy->id,
                    'year' => $year,
                    'month' => $policy->leave_credit_timing === 'monthly' ? $month : null,
                    'balance' => $leaveToCredit,
                    'credited_on' => now(),
                ]);
                $balance->save();

                $this->info("Credited {$leaveToCredit} leave(s) to Employee #{$employee->employee_personal_id} for Policy #{$policy->id}");
            }
        }

        $this->info("Leave credit job completed.");
    }

    private function checkWorkDays($employee, $requiredDays)
    {
        // Count working days from daily_attendance_register
        $workingDays = \DB::table('daily_attendance_register')
            ->where('employee_id', $employee->employee_personal_id)
            ->where('attendance_status', 'p')
            ->whereMonth('attendance_date', Carbon::now()->month)
            ->whereYear('attendance_date', Carbon::now()->year)
            ->count();

        return $workingDays >= $requiredDays;
    }
}
