<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use ZipArchive;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UnmatchedEmployeesExport;
use App\Http\Controllers\AttendanceController;

class ProcessUploadFinalSteps implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $formattedData, $comparisonResults, $branchId, $email;

    /**
     * Create a new job instance.
     */
    public function __construct($formattedData, $comparisonResults, $branchId, $email)
    {
        $this->formattedData = $formattedData;
        $this->comparisonResults = $comparisonResults;
        $this->branchId = $branchId;
        $this->email = $email;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            // Step 1: Parse Dates
            $fromDate = Carbon::parse($this->formattedData['start_date'])->format('Y-m-d');
            $toDate   = Carbon::parse($this->formattedData['end_date'])->format('Y-m-d');

            // Step 2: Get state ID for the branch
            $stateId = DB::table('company_branch')
                ->where('branch_entity_id', $this->branchId)
                ->value('branch_state_id');

            // Step 3: Generate PDF
            $pdfController = app(AttendanceController::class);
            $response = $pdfController->collectPdfGenerate($stateId, $this->branchId, $fromDate, $toDate);

            if ($response) {
                // Step 4: Filter unmatched employees
                $filteredResults = array_filter($this->comparisonResults, function ($result) {
                    return in_array($result['status'], [
                        'DuplicateEmployeeFound',
                        'EmployeeNotFound',
                        'MissingEmployee',
                    ]);
                });

                if (!empty($filteredResults)) {
                    // Step 5: Prepare Excel export data
                    $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
                    foreach ($filteredResults as $index => $row) {
                        $exportData[] = [
                            $index + 1,
                            $row['EMPLOYEE_ID'] ?? 'N/A',
                            $row['status']
                        ];
                    }

                    // Step 6: Store Excel file
                    $fileName = 'unmatched_employees_' . now()->format('Ymd_His') . '.xlsx';
                    Excel::store(new UnmatchedEmployeesExport($exportData), $fileName, 'local');

                    // Step 7: Zip the Excel file
                    $zipFileName = str_replace('.xlsx', '.zip', $fileName);
                    $zipPath = storage_path("app/{$zipFileName}");

                    $zip = new ZipArchive;
                    if ($zip->open($zipPath, ZipArchive::CREATE) === true) {
                        $zip->addFile(storage_path("app/{$fileName}"), $fileName);
                        $zip->close();
                    }

                    // Step 8: Send email with ZIP attachment
                    if (!empty($this->email)) {
                        Mail::raw('Please find attached the unmatched employee report.', function ($message) use ($zipPath) {
                            $message->to($this->email)
                                    ->subject('Unmatched Employee Report')
                                    ->attach($zipPath);
                        });
                    }
                } else {
                    // Step 9: Send success email (no mismatches)
                    if (!empty($this->email)) {
                        Mail::raw('Attendance upload completed successfully.', function ($message) {
                            $message->to($this->email)
                                    ->subject('Attendance Upload Success');
                        });
                    }
                }
            } else {
                Log::error("PDF generation failed for branch_id: {$this->branchId}");
                throw new \Exception("PDF generation failed.");
            }
        } catch (\Throwable $e) {
            Log::error("ProcessUploadFinalSteps Job Failed: " . $e->getMessage(), [
                'branch_id' => $this->branchId,
                'email' => $this->email,
                'exception' => $e,
            ]);

            // Optional: Notify via email
            if (!empty($this->email)) {
                Mail::raw('Attendance upload failed: ' . $e->getMessage(), function ($message) {
                    $message->to($this->email)
                            ->subject('Attendance Upload Failed');
                });
            }

            // Re-throw to allow retry if desired
            throw $e;
        }
    }
}
