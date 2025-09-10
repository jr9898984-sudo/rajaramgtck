<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceByEmployeeController extends Controller
{
    /**
     * Show attendance for one employee for a branch with month/year filter (previous month default).
     * Params: branch_id (required), employee_id (required), month, year
     */
    public function index(Request $request)
    {
        $branchId = (int) $request->query('branch_id');
        $employeeId = (int) $request->query('employee_id');
        $prev = now()->subMonth();
        $defaultMonth = (int) $prev->format('m');
        $defaultYear = (int) $prev->format('Y');
    $hasExplicitMonth = $request->has('month') || $request->has('year');
    $month = (int) $request->query('month', $defaultMonth);
    $year = (int) $request->query('year', $defaultYear);

        if(!$branchId){
            return back()->with('error','branch_id required');
        }

        // If employee not selected yet, show a prompt + list of branch employees, no attendance data
    if(!$employeeId){
            // Fetch employees for branch for selection
            $employeesList = DB::table('emp_company_table as ect')
                ->join('employee_personal_details as epd','epd.emp_per_id','=','ect.employee_personal_id')
                ->select(
                    'ect.employee_personal_id as employee_id',
                    'ect.employee_id as employee_company_id',
                    DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name")
                )
                ->where('ect.company_branch_id',$branchId)
                ->orderBy('epd.first_name')
                ->get();

            $start = \Carbon\Carbon::createFromDate($year,$month,1);

            return view('admin-main-view', [
                'page' => 'Attendance.employee_month_attendance',
                'branchId' => $branchId,
                'employeesList' => $employeesList,
                'employee' => null,
                'month' => $month,
                'year' => $year,
                'formattedMonth' => $start->format('F Y'),
                'days' => [],
                'statusMap' => [],
                'payableDays' => 0,
                'daysInMonth' => $start->daysInMonth,
        'showAll' => false,
        'monthsData' => [],
            ]);
        }

        try {
            $start = Carbon::createFromDate($year,$month,1)->startOfMonth();
            $end   = (clone $start)->endOfMonth();
        } catch (\Exception $e) {
            return back()->with('error','Invalid month/year');
        }

        // Always fetch employees list for branch (for dropdown)
        $employeesList = DB::table('emp_company_table as ect')
            ->join('employee_personal_details as epd','epd.emp_per_id','=','ect.employee_personal_id')
            ->select(
                'ect.employee_personal_id as employee_id',
                'ect.employee_id as employee_company_id',
                DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name")
            )
            ->where('ect.company_branch_id',$branchId)
            ->orderBy('epd.first_name')
            ->get();

        // Validate selected employee belongs to branch
        $emp = DB::table('emp_company_table as ect')
            ->join('employee_personal_details as epd','epd.emp_per_id','=','ect.employee_personal_id')
            ->join('company_branch as cb','cb.branch_entity_id','=','ect.company_branch_id')
            ->select(
                'ect.employee_personal_id as employee_id',
                'ect.employee_id as employee_company_id',
                DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name"),
                'cb.branch_name','cb.branch_entity_id as branch_id'
            )
            ->where('ect.company_branch_id',$branchId)
            ->where('ect.employee_personal_id',$employeeId)
            ->first();

        if(!$emp){
            return back()->with('error','Employee not found in branch');
        }

        $payableSet = ['P','PL','WO','H'];
        $showAll = !$hasExplicitMonth; // default: show all months if user did not supply month/year

        $monthsData = [];
        $days = [];
        $statusMap = [];
        $payableDays = 0;

        $allRows = DB::table('daily_attendance_register as dar')
                ->select('dar.attendance_date','dar.attendance_status')
                ->where('dar.employee_id',$employeeId)
                ->orderBy('dar.attendance_date')
                ->get();

            $grouped = [];
            $now = Carbon::now();
            foreach($allRows as $row){
                $date = Carbon::parse($row->attendance_date);
                // Skip current & future month
                if($date->year > $now->year || ($date->year==$now->year && $date->month >= $now->month)) continue;
                $key = $date->format('Y-m');
                if(!isset($grouped[$key])) $grouped[$key] = [];
                $grouped[$key][$date->day] = $row->attendance_status;
            }
            krsort($grouped); // newest first
            foreach($grouped as $ym => $dayStatuses){
                [$y,$m] = explode('-', $ym);
                $c = Carbon::createFromDate((int)$y,(int)$m,1);
                $dim = $c->daysInMonth;
                $rowStatuses = [];
                $payable = 0;
                for($d=1;$d<=31;$d++){
                    if($d > $dim){
                        $rowStatuses[$d] = 'N/A';
                    } else {
                        $st = $dayStatuses[$d] ?? '';
                        $rowStatuses[$d] = $st;
                        if($st && in_array($st,$payableSet,true)) $payable++;
                    }
                }
                $monthsData[] = [
                    'year' => (int)$y,
                    'month' => (int)$m,
                    'label' => $c->format('F Y'),
                    'statuses' => $rowStatuses,
                    'payableDays' => $payable,
                    'daysInMonth' => $dim,
                ];
            }

        $data = [
            'page' => 'Attendance.employee_month_attendance',
            'employee' => $emp,
            'days' => $days,
            'statusMap' => $statusMap,
            'month' => $month,
            'year' => $year,
            'formattedMonth' => $start->format('F Y'),
            'branchId' => $branchId,
            'payableDays' => $payableDays,
            'daysInMonth' => $start->daysInMonth,
            'employeesList' => $employeesList,
            'showAll' => $showAll,
            'monthsData' => $monthsData,
        ];
        return view('admin-main-view', $data);
    }
}
