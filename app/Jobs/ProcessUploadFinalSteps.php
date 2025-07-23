<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UnmatchedEmployeesExport;

class ProcessUploadFinalSteps implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $tempFileName;

    public function __construct($tempFileName)
    {
        $this->tempFileName = $tempFileName;
    }

    public function handle()
    {
        $path = storage_path("app/attendance_temp/{$this->tempFileName}");

        // Step 1: Validate file existence
        if (!file_exists($path)) {
            Log::error("Temp file not found: {$this->tempFileName}");
            return;
        }

        // Step 2: Decode data
        $data = json_decode(file_get_contents($path), true);
        $formattedData     = $data['formattedData'] ?? [];
        $comparisonResults = $data['comparisonResults'] ?? [];
        $validEmployees    = $data['validEmployees'] ?? [];
        $branchId          = $data['branchId'] ?? null;
        $email             = $data['email'] ?? null;

        if (!$branchId || empty($formattedData)) {
            Log::error("Invalid or incomplete data in temp file: {$this->tempFileName}");
            return;
        }

        // Step 3: Prepare directories
        $reportPath = storage_path("app/attendance_reports/");
        if (!is_dir($reportPath)) {
            mkdir($reportPath, 0777, true);
        }

        $timestamp = now()->timestamp;
        $reportFile = $reportPath . "report_{$timestamp}.txt";

        file_put_contents($reportFile, "Attendance processed for branch ID: {$branchId}\nRecords processed: " . count($validEmployees));

        // Step 4: Generate Excel if unmatched employees exist
        $excelFilePath = null;
        if (!empty($comparisonResults)) {
            try {
                $fileName = 'unmatched_employees_' . now()->format('Ymd_His') . '.xlsx';
                Excel::store(new UnmatchedEmployeesExport($comparisonResults), $fileName, 'local');
                $excelFilePath = storage_path("app/{$fileName}");
            } catch (\Throwable $e) {
                Log::error("Excel export failed: " . $e->getMessage());
            }
        }

        // Step 5: Create ZIP with report and optional Excel
        $zipDir = storage_path("app/attendance_zips/");
        if (!is_dir($zipDir)) {
            mkdir($zipDir, 0777, true);
        }

        $zipPath = $zipDir . "attendance_result_{$timestamp}.zip";

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            $zip->addFile($reportFile, basename($reportFile));
            if ($excelFilePath && file_exists($excelFilePath)) {
                $zip->addFile($excelFilePath, basename($excelFilePath));
            }
            $zip->close();
        } else {
            Log::error("Failed to create ZIP archive at {$zipPath}");
        }

        // Step 6: Send email with or without attachment
        if (!empty($email)) {
            try {
                if (!empty($comparisonResults)) {
                    Mail::raw('Please find attached the unmatched employee report.', function ($message) use ($zipPath, $email) {
                        $message->to($email)
                                ->subject('Unmatched Employee Report')
                                ->attach($zipPath);
                    });
                } else {
                    Mail::raw('Attendance upload completed successfully.', function ($message) use ($email) {
                        $message->to($email)
                                ->subject('Attendance Upload Success');
                    });
                }
            } catch (\Throwable $e) {
                Log::error("Mail sending failed: " . $e->getMessage());
            }
        }

        // Step 7: Cleanup temporary and generated files
        try {
            if (file_exists($path)) unlink($path);
            if (file_exists($reportFile)) unlink($reportFile);
            if ($excelFilePath && file_exists($excelFilePath)) unlink($excelFilePath);
        } catch (\Throwable $e) {
            Log::error("Cleanup failed: " . $e->getMessage());
        }
    }
}
