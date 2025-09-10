<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BranchAttendanceByMonthController extends Controller
{
    /**
     * Display attendance summary + day-wise grid for a branch, month, year.
     * GET params: branch_id (required), month (1-12), year (YYYY)
     */
    public function index(Request $request)
    {
        $branchId = (int) $request->query('branch_id');
        // Default to previous month if not provided
        $prev = now()->subMonth();
        $defaultMonth = (int) $prev->format('m');
        $defaultYear = (int) $prev->format('Y');
        $month = (int) ($request->query('month', $defaultMonth));
        $year = (int) ($request->query('year', $defaultYear));

        if (!$branchId) {
            return back()->with('error', 'branch_id is required');
        }

        // Determine month date range
        try {
            $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $end = (clone $start)->endOfMonth();
        } catch (\Exception $e) {
            return back()->with('error', 'Invalid month/year');
        }

                // Main joined dataset including each daily attendance row for the month; we'll derive employees + attendance map from it
                $rows = DB::table('emp_company_table as ect')
                    ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ect.employee_personal_id')
                    ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'ect.company_branch_id')
                    ->join('company_entity as ce', 'ce.company_entity_id', '=', 'cb.branch_entity_id')
                    ->join('company as c', 'c.company_id', '=', 'ce.company_id')
                    ->leftJoin('monthly_attendance_records as mat', 'mat.employee_id', '=', 'ect.employee_personal_id')
                    ->join('daily_attendance_register as dar', function($join) use ($start, $end) {
                        $join->on('dar.employee_id', '=', 'ect.employee_personal_id')
                             ->whereBetween('dar.attendance_date', [$start->toDateString(), $end->toDateString()]);
                    })
                    ->where('ect.company_branch_id', $branchId)
                    ->select(
                        'ect.employee_personal_id as employee_id',
                        'ect.employee_id as employee_company_id',
                        DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name"),
                        'cb.branch_name',
                        'cb.branch_entity_id as branch_id',
                        'ce.entity_name',
                        'c.company_name',
                        DB::raw('COALESCE(mat.no_of_payable_days, 0) as no_of_payable_days'),
                        'dar.attendance_date',
                        'dar.attendance_status'
                    )
                    ->orderBy('ect.employee_personal_id')
                    ->orderBy('dar.attendance_date')
                    ->get();

                if ($rows->isEmpty()) {
                    return view('admin-main-view', [
                        'page' => 'Attendance.branch_month_attendance',
                        'employees' => collect(),
                        'days' => [],
                        'attMap' => [],
                        'headcount' => 0,
                        'totalPayableDays' => 0,
                        'daysInMonth' => $start->daysInMonth,
                        'formattedMonth' => $start->format('F Y'),
                        'month' => $month,
                        'year' => $year,
                        'branchId' => $branchId,
                        'start' => $start,
                        'end' => $end
                    ]);
                }

                // Derive unique employees & attendance map
                $attMap = [];
                $employeeIndex = [];
                foreach ($rows as $r) {
                    if (!isset($employeeIndex[$r->employee_id])) {
                        // clone minimal employee object
                        $empObj = (object) [
                            'employee_id' => $r->employee_id,
                            'employee_company_id' => $r->employee_company_id,
                            'employee_name' => $r->employee_name,
                            'branch_name' => $r->branch_name,
                            'branch_id' => $r->branch_id,
                            'entity_name' => $r->entity_name,
                            'company_name' => $r->company_name,
                            'no_of_payable_days' => $r->no_of_payable_days
                        ];
                        $employeeIndex[$r->employee_id] = $empObj;
                    }
                    $attMap[$r->employee_id][$r->attendance_date] = $r->attendance_status;
                }
                $employees = collect(array_values($employeeIndex));

    // Days list
        $days = [];
        for ($d = 1; $d <= $start->daysInMonth; $d++) {
            $days[] = Carbon::createFromDate($year, $month, $d)->format('Y-m-d');
        }

        // Enrich employees collection with payable_days from monthly_attendance_records (already COALESCE'd), fallback to 0
        $daysInMonth = $start->daysInMonth;
        $totalPayableDays = 0;
        foreach ($employees as $emp) {
            $emp->payable_days = (int) ($emp->no_of_payable_days ?? 0);
            $totalPayableDays += $emp->payable_days;
        }
        // If still zero for entire branch (no data), fallback to days in month (business rule)
        if ($totalPayableDays === 0) {
            $totalPayableDays = $daysInMonth;
        }

        $data = [
            'page' => 'Attendance.branch_month_attendance',
            'employees' => $employees,
            'days' => $days,
            'attMap' => $attMap,
            'headcount' => $employees->count(),
            'totalPayableDays' => $totalPayableDays,
            'daysInMonth' => $daysInMonth,
            'formattedMonth' => $start->format('F Y'),
            'month' => $month,
            'year' => $year,
            'branchId' => $branchId,
            'start' => $start,
            'end' => $end
        ];

        return view('admin-main-view', $data);
    }
}
