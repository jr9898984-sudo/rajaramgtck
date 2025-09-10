<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportMonthlyEmployeeCounts extends Command
{
    protected $signature = 'export:monthly-employee-counts';
    protected $description = 'Export monthly unique employee counts from attendance and pay tables to Excel.';

    public function handle()
    {
        // Monthly Attendance
        $monthlyCounts = DB::table('monthly_attendance_records as mar')
            ->join('emp_company_table as ec', 'mar.employee_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->select(
                DB::raw('YEAR(mar.monthly_start_date) as year'),
                DB::raw('MONTH(mar.monthly_start_date) as month'),
                'cb.branch_name',
                DB::raw('COUNT(DISTINCT mar.employee_id) as monthly_employee_count')
            )
            ->groupBy('year', 'month', 'cb.branch_name')
            ->get();

        $dailyCounts = DB::table('daily_attendance_register as dar')
            ->join('emp_company_table as ec', 'dar.employee_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->select(
                DB::raw('YEAR(dar.attendance_date) as year'),
                DB::raw('MONTH(dar.attendance_date) as month'),
                'cb.branch_name',
                DB::raw('COUNT(DISTINCT dar.employee_id) as daily_employee_count')
            )
            ->groupBy('year', 'month', 'cb.branch_name')
            ->get();

        $payCounts = DB::table('pay_register as pr')
            ->join('emp_company_table as ec', 'pr.employee_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->select(
                DB::raw('YEAR(pr.monthly_start_date) as year'),
                DB::raw('MONTH(pr.monthly_start_date) as month'),
                'cb.branch_name',
                DB::raw('COUNT(DISTINCT pr.employee_id) as pay_employee_count')
            )
            ->groupBy('year', 'month', 'cb.branch_name')
            ->get();

        $subPayCounts = DB::table('sub_pay_reg as spr')
            ->join('pay_register as pr', 'spr.pay_reg_id', '=', 'pr.pay_reg_id')
            ->join('emp_company_table as ec', 'spr.employee_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->select(
                DB::raw('YEAR(pr.monthly_start_date) as year'),
                DB::raw('MONTH(pr.monthly_start_date) as month'),
                'cb.branch_name',
                DB::raw('COUNT(DISTINCT spr.employee_id) as sub_pay_employee_count')
            )
            ->groupBy('year', 'month', 'cb.branch_name')
            ->get();

        // Merge all counts by year/month/branch_name
        $allStats = [];
        foreach ($monthlyCounts as $stat) {
            $key = $stat->year . '_' . $stat->month . '_' . $stat->branch_name;
            $allStats[$key] = [
                'year' => $stat->year,
                'month' => $stat->month,
                'branch_name' => $stat->branch_name,
                'monthly_employee_count' => $stat->monthly_employee_count,
                'daily_employee_count' => 0,
                'pay_employee_count' => 0,
                'sub_pay_employee_count' => 0
            ];
        }
        foreach ($dailyCounts as $stat) {
            $key = $stat->year . '_' . $stat->month . '_' . $stat->branch_name;
            if (!isset($allStats[$key])) {
                $allStats[$key] = [
                    'year' => $stat->year,
                    'month' => $stat->month,
                    'branch_name' => $stat->branch_name,
                    'monthly_employee_count' => 0,
                    'daily_employee_count' => $stat->daily_employee_count,
                    'pay_employee_count' => 0,
                    'sub_pay_employee_count' => 0
                ];
            } else {
                $allStats[$key]['daily_employee_count'] = $stat->daily_employee_count;
            }
        }
        foreach ($payCounts as $stat) {
            $key = $stat->year . '_' . $stat->month . '_' . $stat->branch_name;
            if (!isset($allStats[$key])) {
                $allStats[$key] = [
                    'year' => $stat->year,
                    'month' => $stat->month,
                    'branch_name' => $stat->branch_name,
                    'monthly_employee_count' => 0,
                    'daily_employee_count' => 0,
                    'pay_employee_count' => $stat->pay_employee_count,
                    'sub_pay_employee_count' => 0
                ];
            } else {
                $allStats[$key]['pay_employee_count'] = $stat->pay_employee_count;
            }
        }
        foreach ($subPayCounts as $stat) {
            $key = $stat->year . '_' . $stat->month . '_' . $stat->branch_name;
            if (!isset($allStats[$key])) {
                $allStats[$key] = [
                    'year' => $stat->year,
                    'month' => $stat->month,
                    'branch_name' => $stat->branch_name,
                    'monthly_employee_count' => 0,
                    'daily_employee_count' => 0,
                    'pay_employee_count' => 0,
                    'sub_pay_employee_count' => $stat->sub_pay_employee_count
                ];
            } else {
                $allStats[$key]['sub_pay_employee_count'] = $stat->sub_pay_employee_count;
            }
        }

        // Write to Excel
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'Month-Year');
    $sheet->setCellValue('B1', 'Branch Name');
    $sheet->setCellValue('C1', 'Monthly Attendance Employee Count');
    $sheet->setCellValue('D1', 'Daily Attendance Employee Count');
    $sheet->setCellValue('E1', 'Pay Register Employee Count');
    $sheet->setCellValue('F1', 'Sub Pay Reg Employee Count');

        $row = 2;
        foreach ($monthlyCounts as $stat) {
            $key = $stat->year . '_' . $stat->month . '_' . $stat->branch_name;
            $allStats[$key] = [
                'year' => $stat->year,
                'month' => $stat->month,
                'branch_name' => $stat->branch_name,
                'monthly_employee_count' => $stat->monthly_employee_count,
                'daily_employee_count' => 0,
                'pay_employee_count' => 0,
                'sub_pay_employee_count' => 0
            ];
        }
        foreach ($dailyCounts as $stat) {
            $key = $stat->year . '_' . $stat->month . '_' . $stat->branch_name;
            if (!isset($allStats[$key])) {
                $allStats[$key] = [
                    'year' => $stat->year,
                    'month' => $stat->month,
                    'branch_name' => $stat->branch_name,
                    'monthly_employee_count' => 0,
                    'daily_employee_count' => $stat->daily_employee_count,
                    'pay_employee_count' => 0,
                    'sub_pay_employee_count' => 0
                ];
            } else {
                $allStats[$key]['daily_employee_count'] = $stat->daily_employee_count;
            }
        }
        foreach ($payCounts as $stat) {
            $key = $stat->year . '_' . $stat->month . '_' . $stat->branch_name;
            if (!isset($allStats[$key])) {
                $allStats[$key] = [
                    'year' => $stat->year,
                    'month' => $stat->month,
                    'branch_name' => $stat->branch_name,
                    'monthly_employee_count' => 0,
                    'daily_employee_count' => 0,
                    'pay_employee_count' => $stat->pay_employee_count,
                    'sub_pay_employee_count' => 0
                ];
            } else {
                $allStats[$key]['pay_employee_count'] = $stat->pay_employee_count;
            }
        }
        foreach ($subPayCounts as $stat) {
            $key = $stat->year . '_' . $stat->month . '_' . $stat->branch_name;
            if (!isset($allStats[$key])) {
                $allStats[$key] = [
                    'year' => $stat->year,
                    'month' => $stat->month,
                    'branch_name' => $stat->branch_name,
                    'monthly_employee_count' => 0,
                    'daily_employee_count' => 0,
                    'pay_employee_count' => 0,
                    'sub_pay_employee_count' => $stat->sub_pay_employee_count
                ];
            } else {
                $allStats[$key]['sub_pay_employee_count'] = $stat->sub_pay_employee_count;
            }
        }

        foreach ($allStats as $stat) {
            $monthName = date('F', mktime(0, 0, 0, $stat['month'], 10));
            $sheet->setCellValue('A'.$row, $monthName . ' ' . $stat['year']);
            $sheet->setCellValue('B'.$row, $stat['branch_name']);
            $sheet->setCellValue('C'.$row, $stat['monthly_employee_count']);
            $sheet->setCellValue('D'.$row, $stat['daily_employee_count']);
            $sheet->setCellValue('E'.$row, $stat['pay_employee_count']);
            $sheet->setCellValue('F'.$row, $stat['sub_pay_employee_count']);
            $row++;
        }

        $fileName = 'monthly_employee_counts_' . date('YmdHis') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save(storage_path('app/' . $fileName));
        $this->info("Excel file exported: storage/app/$fileName");
        return 0;
    }
}
