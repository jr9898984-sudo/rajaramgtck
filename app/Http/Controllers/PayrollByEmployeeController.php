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
    $branchId = (int) $request->query('branch_id');
    $employeeId = (int) $request->query('employee_id');

        if (!$branchId) {
            return back()->with('error', 'branch_id required');
        }

        // Employee list for branch (for dropdown)
        $employeesList = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ec.employee_personal_id')
            ->select(
                'ec.employee_personal_id as employee_id',
                'ec.employee_id as employee_company_id',
                DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name")
            )
            ->where('ec.company_branch_id', $branchId)
            ->orderBy('epd.first_name')
            ->get();

        if (!$employeeId) {
            return view('admin-main-view', [
                'page' => 'Payroll.payroll_by_employee',
                'branchId' => $branchId,
                'employeesList' => $employeesList,
                'employee' => null,
                'records' => [],
            ]);
        }

        // Validate employee in branch
        $employee = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as eb', 'eb.branch_entity_id', '=', 'ec.company_branch_id')
            ->select(
                'ec.employee_personal_id as employee_id',
                'ec.employee_id as employee_company_id',
                DB::raw("TRIM(CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name)) as employee_name"),
                'eb.branch_name',
                'eb.branch_entity_id as branch_id'
            )
            ->where('ec.company_branch_id', $branchId)
            ->where('ec.employee_personal_id', $employeeId)
            ->first();
        if (!$employee) {
            return back()->with('error', 'Employee not found in branch');
        }

        $records = DB::table('pay_register as pg')
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pg.pay_reg_id')
            ->join('emp_company_table as ec', 'pg.employee_id', '=', 'ec.employee_personal_id')
            ->where('pg.is_active', 1)
            ->where('pg.employee_id', $employeeId)
            ->select(
                'pg.pay_reg_id',
                'pg.monthly_start_date',
                'pg.monthly_end_date',
                'spr.id as sub_id'
            )
            ->orderBy('pg.monthly_start_date', 'desc')
            ->get();
        return view('admin-main-view', [
            'page' => 'Payroll.payroll_by_employee',
            'branchId' => $branchId,
            'employeesList' => $employeesList,
            'employee' => $employee,
            'records' => $records,
        ]);
    }
}
