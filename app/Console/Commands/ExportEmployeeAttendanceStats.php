<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportEmployeeAttendanceStats extends Command
{
    protected $signature = 'export:employee-attendance-stats';
    protected $description = 'Export employee details with attendance and pay register counts grouped by month/year to Excel.';

    public function handle()
    {
        // Query with joins
        $employees = DB::table('employee_personal_details as e')
            ->join('emp_company_table as ec', 'e.emp_per_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->select(
                'e.first_name as employee_name',
                'e.emp_per_id as employee_id',
                'ec.employee_id as company_employee_id',

                'cb.branch_entity_id as branch_id',
                'cb.branch_name'
            )
            ->get();

        // Prepare attendance/pay counts grouped by employee, month, year
        $monthlyStats = DB::table('monthly_attendance_records as mar')
            ->join('emp_company_table as ec', 'mar.employee_id', '=', 'ec.employee_id')
            ->select(
                'mar.employee_id',
                'ec.company_id',
                'ec.company_branch_id',
                DB::raw('YEAR(mar.monthly_start_date) as year'),
                DB::raw('MONTH(mar.monthly_start_date) as month'),
                DB::raw('COUNT(*) as monthly_count')
            )
            ->groupBy('mar.employee_id', 'ec.company_id', 'ec.company_branch_id', 'year', 'month')
            ->get();

        $dailyStats = DB::table('daily_attendance_register as dar')
            ->join('emp_company_table as ec', 'dar.employee_id', '=', 'ec.employee_id')
            ->select(
                'dar.employee_id',
                'ec.company_id',
                'ec.company_branch_id',
                DB::raw('YEAR(dar.attendance_date) as year'),
                DB::raw('MONTH(dar.attendance_date) as month'),
                DB::raw('COUNT(*) as daily_count')
            )
            ->groupBy('dar.employee_id', 'ec.company_id', 'ec.company_branch_id', 'year', 'month')
            ->get();

        $payStats = DB::table('pay_register as pr')
            ->join('emp_company_table as ec', 'pr.employee_id', '=', 'ec.employee_id')
            ->select(
                'pr.employee_id',
                'ec.company_id',
                'ec.company_branch_id',
                DB::raw('YEAR(pr.monthly_start_date) as year'),
                DB::raw('MONTH(pr.monthly_start_date) as month'),
                DB::raw('COUNT(*) as pay_count')
            )
            ->groupBy('pr.employee_id', 'ec.company_id', 'ec.company_branch_id', 'year', 'month')
            ->get();

        $subPayStats = DB::table('sub_pay_reg as spr')
            ->join('pay_register as pr', 'spr.pay_reg_id', '=', 'pr.pay_reg_id')
            ->join('emp_company_table as ec', 'spr.employee_id', '=', 'ec.employee_id')
            ->select(
                'spr.employee_id',
                'ec.company_id',
                'ec.company_branch_id',
                DB::raw('YEAR(pr.monthly_start_date) as year'),
                DB::raw('MONTH(pr.monthly_start_date) as month'),
                DB::raw('COUNT(*) as sub_pay_count')
            )
            ->groupBy('spr.employee_id', 'ec.company_id', 'ec.company_branch_id', 'year', 'month')
            ->get();

        // Prepare Excel data
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Employee ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Company Employee ID');
        $sheet->setCellValue('D1', 'Branch ID');
        $sheet->setCellValue('E1', 'Branch Name');
    $sheet->setCellValue('F1', 'Month-Year');
    $sheet->setCellValue('G1', 'Monthly Attendance');
    $sheet->setCellValue('H1', 'Daily Attendance');
    $sheet->setCellValue('I1', 'Pay Register');
    $sheet->setCellValue('J1', 'Sub Pay Reg');

        // Build a lookup for employee details
        $employeeLookup = [];
        foreach ($employees as $emp) {
            $employeeLookup[$emp->employee_id] = $emp;
        }

        // Merge stats with employee details
        $row = 2;
        foreach ($monthlyStats as $stat) {
            $emp = $employeeLookup[$stat->employee_id] ?? null;
            if (!$emp) continue;
            $key = $stat->employee_id . '_' . $stat->year . '_' . $stat->month;
            $daily = collect($dailyStats)->where('employee_id', $stat->employee_id)->where('year', $stat->year)->where('month', $stat->month)->first();
            $pay = collect($payStats)->where('employee_id', $stat->employee_id)->where('year', $stat->year)->where('month', $stat->month)->first();
            $subpay = collect($subPayStats)->where('employee_id', $stat->employee_id)->where('year', $stat->year)->where('month', $stat->month)->first();
            $sheet->setCellValue('A'.$row, $emp->employee_id);
            $sheet->setCellValue('B'.$row, $emp->employee_name ?? '');
            $sheet->setCellValue('C'.$row, $emp->company_employee_id ?? '');
            $sheet->setCellValue('D'.$row, $emp->branch_id);
            $sheet->setCellValue('E'.$row, $emp->branch_name);
            $monthName = date('F', mktime(0, 0, 0, $stat->month, 10));
            $sheet->setCellValue('F'.$row, $monthName . ' ' . $stat->year);
            $sheet->setCellValue('G'.$row, $stat->monthly_count);
            $sheet->setCellValue('H'.$row, $daily ? $daily->daily_count : 0);
            $sheet->setCellValue('I'.$row, $pay ? $pay->pay_count : 0);
            $sheet->setCellValue('J'.$row, $subpay ? $subpay->sub_pay_count : 0);
            $row++;
        }

        // Optionally, add rows for employees with only daily/pay/subpay stats but no monthly attendance
        // ...existing code...

        // Save Excel file
        $fileName = 'employee_attendance_stats_' . date('YmdHis') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save(storage_path('app/' . $fileName));
        $this->info("Excel file exported: storage/app/$fileName");
        return 0;
    }
}
