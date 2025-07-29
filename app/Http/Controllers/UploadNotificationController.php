<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\GenericUploadNotificationMail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Excel;
use App\Exports\UnmatchedEmployeesExport;

class UploadNotificationController extends Controller
{
    public function sendNotificationWithReport($comparisonResults, $insertCount, $updateCount, $userId, $reportType, $companyId, $entityId, $branchId)
    {
        // Fetch user info
        $user = User::find($userId);
        $email = optional($user)->email;
        $userName = optional($user)->name ?? 'Valued User';

        if (!$email) return;

        // Fetch company and branch names (safe fallback)
        $companyName = $companyId ? DB::table('company')->where('company_id', $companyId)->value('company_name') : 'N/A';
        $branchName = $branchId ? DB::table('company_branch')->where('branch_entity_id', $branchId)->value('branch_name') : 'N/A';

        // Default values
        $zipPath = null;
        $hasUnmatched = false;

        // Check for comparison data and unmatched rows
        $filteredResults = array_filter($comparisonResults ?? [], function ($r) {
            return isset($r['status']) && in_array($r['status'], [
                'DuplicateEmployeeFound',
                'EmployeeNotFound',
                'MissingEmployeeID',
                'MissingData'
            ]);
        });

        $hasUnmatched = !empty($filteredResults);

        if ($hasUnmatched) {
            // Generate Excel and ZIP report
            $timestamp = now()->format('Ymd_His');
            $fileName = "unmatched_employees_{$timestamp}.xlsx";
            $zipFileName = "unmatched_employees_{$timestamp}.zip";
            $excelPath = storage_path("app/$fileName");
            $zipPath = storage_path("app/$zipFileName");

            // Prepare Excel export data
            $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
            foreach ($filteredResults as $index => $r) {
                $exportData[] = [$index + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
            }

            Excel::store(new UnmatchedEmployeesExport($exportData), $fileName, 'local');

            // Create ZIP
            $zip = new ZipArchive;
            if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
                if (file_exists($excelPath)) {
                    $zip->addFile($excelPath, $fileName);
                }

                // Optionally include any unmatched docs folder
                $folderPath = storage_path('app/docs/unmatched');
                if (file_exists($folderPath)) {
                    $files = new \RecursiveIteratorIterator(
                        new \RecursiveDirectoryIterator($folderPath),
                        \RecursiveIteratorIterator::LEAVES_ONLY
                    );

                    foreach ($files as $file) {
                        if (!$file->isDir()) {
                            $filePath = $file->getRealPath();
                            $relativePath = 'docs/unmatched/' . substr($filePath, strlen($folderPath) + 1);
                            $zip->addFile($filePath, $relativePath);
                        }
                    }
                }

                $zip->close();
            }

            // Delete original Excel file
            if (file_exists($excelPath)) {
                unlink($excelPath);
            }
        }

        // Email subject and body
        $subject = $hasUnmatched
            ? "$reportType Upload Completed – Unmatched Records Found"
            : "$reportType Upload Completed Successfully";

        $body = "The upload process for **$reportType** has completed successfully.\n\n"
              . "📌 **Company:** $companyName\n"
              . "📍 **Branch:** $branchName\n"
              . "✅ **Inserted Records:** $insertCount\n"
              . "♻️ **Updated Records:** $updateCount\n";

        if ($hasUnmatched) {
            $body .= "\n\n⚠️ **Note:** Some records were unmatched (e.g., missing or invalid employee entries). "
                  . "Please find the attached ZIP file containing unmatched employee data for review.";
        }

        // Send email with optional attachment
        Mail::to($email)->send(new GenericUploadNotificationMail(
            $subject,
            $body,
            $zipPath,
            $userName
        ));
    }
}
