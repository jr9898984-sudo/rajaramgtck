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

        // Base employee list for branch (active employees)
        $employees = DB::table('emp_company_table as ect')
            ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ect.employee_personal_id')
            ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'ect.company_branch_id')
            ->join('company_entity as ce', 'ce.company_entity_id', '=', 'cb.branch_entity_id')
            ->join('company as c', 'c.company_id', '=', 'ce.company_id')
            ->select(
                'ect.employee_personal_id as employee_id',
                'ect.employee_id as employee_company_id',
                // Build full employee name from personal detail parts (handles nullable middle name)
                DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name"),
                'cb.branch_name',
                'cb.branch_entity_id as branch_id',
                'ce.entity_name',
                'c.company_name'
            )
            ->where('ect.company_branch_id', $branchId)
            ->distinct()
            ->get();

        if ($employees->isEmpty()) {
            $data = [
                'page' => 'Attendance.branch_month_attendance',
                'employees' => collect(),
                'days' => [],
                'summary' => [],
                'month' => $month,
                'year' => $year,
                'branchId' => $branchId,
            ];
            return view('admin-main-view', $data);
        }

        // Attendance records for month for employees in branch
        $employeeIds = $employees->pluck('employee_id')->all();
        $attendance = DB::table('daily_attendance_register as dar')
            ->select('dar.employee_id', 'dar.attendance_date', 'dar.attendance_status')
            ->whereIn('dar.employee_id', $employeeIds)
            ->whereBetween('dar.attendance_date', [$start->toDateString(), $end->toDateString()])
            ->get();

        // Days list
        $days = [];
        for ($d = 1; $d <= $start->daysInMonth; $d++) {
            $days[] = Carbon::createFromDate($year, $month, $d)->format('Y-m-d');
        }

        // Build map employee -> date -> status
        $attMap = [];
        foreach ($attendance as $row) {
            $attMap[$row->employee_id][$row->attendance_date] = $row->attendance_status;
        }

        // Compute summary (payable days: count of statuses considered payable)
        $payableSet = ['P', 'PL', 'WO', 'H']; // adjust if needed
        $summary = [];
        foreach ($employees as $emp) {
            $payable = 0;
            foreach ($days as $date) {
                $st = $attMap[$emp->employee_id][$date] ?? null;
                if ($st && in_array($st, $payableSet, true))
                    $payable++;
            }
            $summary[$emp->employee_id] = [
                'employee_id' => $emp->employee_id,
                'employee_name' => $emp->employee_name,
                'payable_days' => $payable,
            ];
        }

        $data = [
            'page' => 'Attendance.branch_month_attendance',
            'employees' => $employees,
            'days' => $days,
            'attMap' => $attMap,
            'summary' => $summary,
            'month' => $month,
            'year' => $year,
            'branchId' => $branchId,
            'start' => $start,
            'end' => $end
        ];

        return view('admin-main-view', $data);
    }
}
