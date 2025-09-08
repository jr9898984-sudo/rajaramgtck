<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayrollByEmployeeController extends Controller
{
    /**
     * Show payroll (pay_register + sub_pay_reg) for one employee.
     * GET: branch_id (required), employee_id (optional), month, year
     * If no employee_id -> show employee picker only.
     * If no explicit month/year -> show all past months (exclude current/future) for that employee.
     */
    public function index(Request $request)
    {
        $branchId   = (int) $request->query('branch_id');
        $employeeId = (int) $request->query('employee_id');
        $hasExplicitMonth = $request->has('month') || $request->has('year');
        $prev = now()->subMonth();
        $defaultMonth = (int)$prev->format('m');
        $defaultYear  = (int)$prev->format('Y');
        $month = (int) $request->query('month', $defaultMonth);
        $year  = (int) $request->query('year', $defaultYear);

        if(!$branchId){
            return back()->with('error','branch_id required');
        }

        // Employee list for branch (for dropdown)
        $employeesList = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as epd','epd.emp_per_id','=','ec.employee_personal_id')
            ->select(
                'ec.employee_personal_id as employee_id',
                'ec.employee_id as employee_company_id',
                DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name")
            )
            ->where('ec.company_branch_id',$branchId)
            ->orderBy('epd.first_name')
            ->get();

        if(!$employeeId){
            return view('admin-main-view', [
                'page' => 'Payroll.payroll_by_employee',
                'branchId' => $branchId,
                'employeesList' => $employeesList,
                'employee' => null,
                'showAll' => false,
                'monthsData' => [],
                'records' => [],
                'month' => $month,
                'year' => $year,
            ]);
        }

        // Validate employee in branch
        $employee = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as epd','epd.emp_per_id','=','ec.employee_personal_id')
            ->join('company_branch as eb','eb.branch_entity_id','=','ec.company_branch_id')
            ->select(
                'ec.employee_personal_id as employee_id',
                'ec.employee_id as employee_company_id',
                DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name"),
                'eb.branch_name','eb.branch_entity_id as branch_id'
            )
            ->where('ec.company_branch_id',$branchId)
            ->where('ec.employee_personal_id',$employeeId)
            ->first();
        if(!$employee){ return back()->with('error','Employee not found in branch'); }

        $showAll = !$hasExplicitMonth;
        $monthsData = [];
        $records = [];

        if($showAll){
            // All past months payroll for employee (exclude current + future month)
            $rows = DB::table('pay_register as pg')
                ->join('sub_pay_reg as spr','spr.pay_reg_id','=','pg.pay_reg_id')
                ->join('emp_company_table as ec','pg.employee_id','=','ec.employee_personal_id')
                ->join('company_branch as eb','ec.company_branch_id','=','eb.branch_entity_id')
                ->join('company_entity as ce','eb.company_entity_id','=','ce.company_entity_id')
                ->join('company as c','ce.company_id','=','c.company_id')
                ->join('emp_jobs_dept_detail as ej','ec.employee_personal_id','=','ej.employee_personal_id')
                ->join('employee_personal_details as epd','ej.employee_personal_id','=','epd.emp_per_id')
                ->where('pg.is_active',1)
                ->where('pg.employee_id',$employeeId)
                ->select(
                    'pg.pay_reg_id','pg.monthly_start_date','pg.monthly_end_date',
                    DB::raw("DATE_FORMAT(pg.monthly_start_date,'%Y-%m') as ym"),
                    'spr.id as sub_id'
                )
                ->orderBy('pg.monthly_start_date','desc')
                ->get();
            $now = Carbon::now();
            foreach($rows as $r){
                $startDate = Carbon::parse($r->monthly_start_date);
                if($startDate->year > $now->year || ($startDate->year==$now->year && $startDate->month >= $now->month)) continue; // skip current/future
                $monthsData[] = [
                    'label' => $startDate->format('F Y'),
                    'pay_reg_id' => $r->pay_reg_id,
                    'monthly_start_date' => $r->monthly_start_date,
                    'monthly_end_date' => $r->monthly_end_date,
                ];
            }
        } else {
            // Single month -> fetch records in that period
            try { $start = Carbon::createFromDate($year,$month,1)->startOfMonth(); $end = (clone $start)->endOfMonth(); }
            catch(\Exception $e){ return back()->with('error','Invalid month/year'); }
            $records = DB::table('pay_register as pg')
                ->join('sub_pay_reg as spr','spr.pay_reg_id','=','pg.pay_reg_id')
                ->where('pg.is_active',1)
                ->where('pg.employee_id',$employeeId)
                ->whereBetween('pg.monthly_start_date',[$start->toDateString(), $end->toDateString()])
                ->select('pg.pay_reg_id','pg.monthly_start_date','pg.monthly_end_date','spr.*')
                ->orderBy('pg.monthly_start_date')
                ->get();
        }

        return view('admin-main-view', [
            'page' => 'Payroll.payroll_by_employee',
            'branchId' => $branchId,
            'employeesList' => $employeesList,
            'employee' => $employee,
            'showAll' => $showAll,
            'monthsData' => $monthsData,
            'records' => $records,
            'month' => $month,
            'year' => $year,
        ]);
    }
}
