<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayrollByMonthController extends Controller
{
    /**
     * Show payroll for a branch by month (list employees payroll rows for that payroll month range).
     * GET: branch_id (required), month, year (default previous month)
     */
    public function index(Request $request)
    {
        $branchId = (int) $request->query('branch_id');
        if (!$branchId) {
            return back()->with('error', 'branch_id required');
        }
        $prev = now()->subMonth();
        $defaultMonth = (int) $prev->format('m');
        $defaultYear = (int) $prev->format('Y');
        $month = (int) $request->query('month', $defaultMonth);
        $year = (int) $request->query('year', $defaultYear);
        try {
            $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $end = (clone $start)->endOfMonth();
        } catch (\Exception $e) {
            return back()->with('error', 'Invalid month/year');
        }

        // Get payroll records in month date range for branch
        $rows = DB::table('pay_register as pg')
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pg.pay_reg_id')
            ->join('emp_company_table as ec', 'pg.employee_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->join('company_entity as ce', 'eb.company_entity_id', '=', 'ce.company_entity_id')
            ->join('company as c', 'ce.company_id', '=', 'c.company_id')
            ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->join('employee_personal_details as epd', 'ej.employee_personal_id', '=', 'epd.emp_per_id')
            ->where('pg.is_active', 1)
            ->where('ec.company_branch_id', $branchId)
            ->whereBetween('pg.monthly_start_date', [$start->toDateString(), $end->toDateString()])
            ->select(
                'spr.*',
                'pg.pay_reg_id',
                'pg.monthly_start_date',
                'pg.monthly_end_date',
                'ec.employee_personal_id as employee_id',
                'ec.employee_id as employee_company_id',
                DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name"),
                'eb.branch_name',
                'eb.branch_entity_id as branch_id'
            )
            ->orderBy('employee_name')
            ->get();
        $daysInMonth = $start->daysInMonth;
        return view('admin-main-view', [
            'page' => 'Payroll.payroll_by_month',
            'branchId' => $branchId,
            'headcount' => $rows->count(),
            'month' => $month,
            'year' => $year,
            'daysInMonth' => $daysInMonth,
            'formattedMonth' => $start->format('F Y'),
            'rows' => $rows,
        ]);
    }
}
