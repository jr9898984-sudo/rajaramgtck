<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use ZipArchive;
use App\Exports\MismatchedEmployeeExport;

class ExportMismatchedEmployees extends Command
{
    protected $signature = 'export:mismatched-employees';
    protected $description = 'Export mismatched employee records into an Excel file and zip it';

    public function handle()
    {
        // Dummy input data (replace this with your real logic)
        $comparisonResults = [
            ['EMPLOYEE_ID' => 'EMP001', 'status' => 'DuplicateEmployeeFound'],
            ['EMPLOYEE_ID' => 'EMP002', 'status' => 'EmployeeNotFound'],
            ['EMPLOYEE_ID' => 'EMP003', 'status' => 'Valid'],
            ['EMPLOYEE_ID' => 'EMP004', 'status' => 'MissingEmployee'],
        ];

        // Filter needed statuses
        $filteredResults = array_filter($comparisonResults, fn($r) =>
            in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployee'])
        );

        if (empty($filteredResults)) {
            $this->warn('No mismatched employees to export.');
            return 0;
        }

        // Prepare data
        $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
        foreach ($filteredResults as $index => $r) {
            $exportData[] = [$index + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
        }

        // Store Excel
        $excelName = 'mismatched_employees.xlsx';
        $excelPath = 'temp/' . $excelName;
        Excel::store(new MismatchedEmployeeExport($exportData), $excelPath, 'local');

        // Create ZIP
        $zipName = 'mismatched_employees.zip';
        $zipPath = storage_path("app/temp/{$zipName}");

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $zip->addFile(storage_path("app/{$excelPath}"), $excelName);
            $zip->close();
            $this->info("ZIP file created at: storage/app/temp/{$zipName}");
        } else {
            $this->error('Failed to create ZIP file.');
            return 1;
        }

        return 0;
    }
}
