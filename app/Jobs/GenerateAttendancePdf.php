<?php

namespace App\Jobs;

use App\Http\Controllers\AllPdfGenrationForms;
use App\Http\Controllers\S3FileUploadController;
use Carbon\CarbonPeriod;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PDF;

class GenerateAttendancePdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $stateId, $branchId, $fromDate, $toDate;

    public function __construct($stateId, $branchId, $fromDate, $toDate)
    {
        $this->stateId = $stateId;
        $this->branchId = $branchId;
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
    }

    public function handle()
    {
        try {
            // Instantiate controllers
            $formService = new AllPdfGenrationForms();
            $uploadService = new S3FileUploadController();

            // Step 1: Fetch attendance data
            $dataFetched = $formService->fetchAttendanceData('attendance', $this->branchId, $this->fromDate, $this->toDate);

            $detailsData = $dataFetched['attendanceData'];
            $dailyPCounts = $dataFetched['dailyPCounts'];
            $totalPayableDays = $dataFetched['totalPayableDays'];
            $salaryData = $dataFetched['salaryData'];
            $totalOtHours = $dataFetched['totalOtHours'];
            $totalLeaveCount = $dataFetched['totalLeaveCount'];
            $calculateTotalOvertime = $dataFetched['calculateTotalOvertime'];

            $employeeIds = $detailsData->pluck('employee_personal_id')->toArray();
            $month = date('m', strtotime($this->fromDate));
            $year = date('Y', strtotime($this->fromDate));

            $dates = collect(CarbonPeriod::create($this->fromDate, $this->toDate))->map(fn($date) => $date->format('Y-m-d'))->toArray();

            $dailyAttendance = DB::table('daily_attendance_register')
                ->whereIn('employee_id', $employeeIds)
                ->whereBetween('attendance_date', [$this->fromDate, $this->toDate])
                ->orderBy('employee_id')
                ->orderBy('attendance_date')
                ->get()
                ->groupBy('employee_id');

            $maleCount = $detailsData->where('gender', 'male')->count();
            $femaleCount = $detailsData->where('gender', 'female')->count();

            $data = [
                'details' => $detailsData,
                'malecount' => $maleCount,
                'femalecount' => $femaleCount,
                'dates' => $dates,
                'dailyAttendance' => $dailyAttendance,
                'dailyPCounts' => $dailyPCounts,
                'totalPayableDays' => $totalPayableDays,
                'salaryData' => $salaryData,
                'totalOtHours' => $totalOtHours,
                'totalLeaveCount' => $totalLeaveCount,
                'calculateTotalOvertime' => $calculateTotalOvertime,
            ];

            $form = $formService->getFirstActiveAttendanceForm($this->stateId);
            if (!$form) {
                Log::warning("No active attendance form found for state {$this->stateId}");
                return false;
            }

            $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";
            $pdfContent = PDF::loadView($pdfViewName, $data)
                ->setPaper('a1', 'landscape')
                ->output();

            $filename = "monthly_attendance_{$this->branchId}_{$year}_{$month}.pdf";
            $folderPath = "state_{$this->stateId}/entity_{$this->branchId}/attendance_register/";

            $uploadedFiles = $uploadService->uploadRawFile([
                [
                    'content' => $pdfContent,
                    'foldername' => $folderPath,
                    'fileName' => $filename,
                    'document_type' => 'monthly_attendance',
                ]
            ], 'Attdenceform', $this->branchId);

            if (empty($uploadedFiles[0]['url'])) {
                Log::error("Failed to upload PDF for branch {$this->branchId}");
                return false;
            }

            $pdfUrl = $uploadedFiles[0]['url'];
            $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');
            $formType = 'monthly_attendance';

            $existingPdf = DB::table('pdf_registrations')
                ->where('branch_id', $this->branchId)
                ->where('formtype', $formType)
                ->whereDate('formdate', $this->fromDate)
                ->whereDate('todate', $this->toDate)
                ->first();

            $registrationData = [
                'branch_id' => $this->branchId,
                'formtype' => $formType,
                'registered_url' => $pdfPath,
                'state_id' => $this->stateId,
                'formdate' => $this->fromDate,
                'todate' => $this->toDate,
                'is_active' => 1,
                'updated_at' => now(),
            ];

            if ($existingPdf) {
                DB::table('pdf_registrations')
                    ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                    ->update($registrationData);
            } else {
                $registrationData['created_at'] = now();
                DB::table('pdf_registrations')->insert($registrationData);
            }

            Log::info("✅ Attendance PDF generated and saved for branch {$this->branchId}");
            return true;

        } catch (\Throwable $e) {
            Log::error('PDF generation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
}
