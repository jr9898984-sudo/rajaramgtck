<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use App\Models\StateWiseAllForms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use PDF;
use App\Models\AttendanceRegister;
use App\Models\PayRegister;
use App\Helpers\S3UploadHelper;
use App\Models\CompanyWiseBulkUpload;
use App\Jobs\ProcessStateFormsJob;
use App\Models\StateFormPdf;


use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Smalot\PdfMerger\PdfMerger;
use ZipArchive;
use App\Mail\StateFormsProcessingReportMail;
use iio\libmergepdf\Merger;









class CompanyWiseBulkUploadController extends Controller
{
    protected $CompanyHierarchyController;
    protected $AllPdfGenrationForms;
    protected $EaseCompliancePdfController;
    protected $WorkmenForm1Controller;
    protected $AccidentController;
    protected $LeaveRegisterController;

    // Constructor for injecting dependencies
    public function __construct(CompanyHierarchyController $CompanyHierarchyController, AllPdfGenrationForms $AllPdfGenrationForms, EaseCompliancePdfController $EaseCompliancePdfController, WorkmenForm1Controller $WorkmenForm1Controller, AccidentController $AccidentController, LeaveRegisterController $LeaveRegisterController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->AllPdfGenrationForms = $AllPdfGenrationForms;
        $this->EaseCompliancePdfController = $EaseCompliancePdfController;
        $this->WorkmenForm1Controller = $WorkmenForm1Controller;
        $this->AccidentController = $AccidentController;
        $this->LeaveRegisterController = $LeaveRegisterController;
    }

    public function index(Request $request)
    {



        $data['userEmail'] = session('user_details')['email'];
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $query = DB::table('attendance_register as ag')
            ->join('company_branch as eb', 'ag.branch_entity_id', '=', 'eb.branch_entity_id')
            ->join('company_entity as ce', 'eb.company_entity_id', '=', 'ce.company_entity_id')
            ->join('company as c', 'ce.company_id', '=', 'c.company_id')
            ->leftJoin('states', 'eb.branch_state_id', '=', 'states.id')
            ->where('ag.is_active', 1)
            ->select(
                'ag.monthly_start_date',
                'eb.branch_entity_id',
                'eb.branch_name',
                'eb.branch_prefix',
                'c.company_name',
                'ag.branch_entity_id',
                'ce.company_id',
                'eb.company_entity_id',
                'ce.entity_name',
                'states.id',
                'states.state_name'
            )
            ->groupBy(
                'ag.monthly_start_date',
                'eb.branch_entity_id',
                'eb.branch_name',
                'eb.branch_prefix',
                'c.company_name',
                'ce.entity_name',
                'states.id',
                'states.state_name'
            )
            ->orderBy('ag.monthly_start_date', 'asc');

        $data['attendance'] = $query->get();
        $data['page'] = "CompanyWiseBulkUpload.company_wise_bulk_list";

        return view('admin-main-view')->with($data);

    }

        public function generateChildLabourForm($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $functionName = 'generateChildLabourForm';

            // Prepare month-year string
            $month_year = $year . '-' . sprintf('%02d', $month);

            // Fetch form details from your service
            $detailsData = $this->AllPdfGenrationForms->childLabour($branchId, $month_year, $stateId);

            // Get the active form template for the specified state
            $stwa = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%CL%') // CL - Child Labour
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return ['error' => "$functionName: No active child labour form prefix found for this state."];
            }

            // Generate view name
            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;
            $pdfViewName = "{$directory_name}.{$form_name}";

            // Check if the blade view exists
            if (!view()->exists($pdfViewName)) {
                return ['error' => "$functionName: The view '{$pdfViewName}' does not exist."];
            }

            // Data passed to the PDF view
            $pdfData = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];

            // Generate the PDF content
            try {
                $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                    ->setPaper('a4', 'landscape')
                    ->output();
            } catch (\Exception $e) {
                return ['error' => "$functionName: Failed to generate PDF - " . $e->getMessage()];
            }

            // Define the storage path (using 'public' disk here)
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/ChildLabourForm.pdf";

            // Save PDF content to storage
            $saved = Storage::disk('public')->put($s3Path, $pdfContent);
            if (!$saved) {
                return ['error' => "$functionName: Failed to save PDF to storage."];
            }

            // Save metadata in DB
            $saveRequest = [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'entity_id'  => $entityId,
                'branch_id'  => $branchId,
                'state_id'   => $stateId,
                'form_name'  => $form_name,
                'pdf_path'   => $s3Path,
                'month'      => $month,
                'year'       => $year,
            ];

            $saveResult = $this->savestateformpdf($saveRequest);

            if (!$saveResult) {
                return ['error' => "$functionName: Failed to save PDF metadata to database."];
            }

            return ['success' => true, 'message' => "$functionName: PDF generated and saved successfully."];
        }

        // public function generateAttendancePdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        // {
        //     $functionName = 'generateAttendancePdf';

        //   $attendanceData = AttendanceRegister::whereMonth('attendance_register.monthly_start_date', $month)
        //                     ->whereYear('attendance_register.monthly_start_date', $year)
        //                     ->where('attendance_register.is_active', 1)
        //                     ->where('attendance_register.branch_entity_id', $branchId)
        //                     ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
        //                     ->where('company_branch.is_active', 1)
        //                     ->select('attendance_register.monthly_start_date', 'attendance_register.monthly_end_date', 'company_branch.branch_prefix')
        //                     ->groupBy('attendance_register.monthly_start_date', 'attendance_register.monthly_end_date', 'company_branch.branch_prefix')
        //                     ->get();

        //     if ($attendanceData->isEmpty()) {
        //         return ['error' => "{$functionName}: No attendance data found for this branch in the given month/year."];
        //     }

        //     foreach ($attendanceData as $cycle) {
        //         try {
        //             $startDateCycle = Carbon::parse($cycle->monthly_start_date);
        //             $endDateCycle = Carbon::parse($cycle->monthly_end_date);
        //             $branchCode = $cycle->branch_prefix;
        //         } catch (\Exception $e) {
        //             return ['error' => "{$functionName}: Invalid date format."];
        //         }

        //         $dataFetched = $this->AllPdfGenrationForms->fetchAttendanceData(
        //             'attendance',
        //             $branchId,
        //             $startDateCycle,
        //             $endDateCycle,
        //             $branchCode
        //         );

        //         if (empty($dataFetched) || empty($dataFetched['attendanceData'])) {
        //             return ['error' => "{$functionName}: No attendance data retrieved for this cycle."];
        //         }

        //         $detailsData = $dataFetched['attendanceData'];
        //         if ($detailsData->isEmpty()) {
        //             return ['error' => "{$functionName}: No attendance details found for this cycle."];
        //         }

        //         $stateWiseForm = StateWiseAllForms::where('state_id', $stateId)
        //             ->where('form_prefix', 'LIKE', '%AR%')
        //             ->where('is_active', 1)
        //             ->first();

        //         if (!$stateWiseForm) {
        //             return ['error' => "{$functionName}: No active state-wise form found for this state."];
        //         }

        //         $pdfViewName = "{$stateWiseForm->directory_name}.{$stateWiseForm->html_form_name}";

        //         $dates = [];
        //         $tempDate = $startDateCycle->copy();
        //         while ($tempDate <= $endDateCycle) {
        //             $dates[] = $tempDate->format('d-m-Y');
        //             $tempDate->addDay();
        //         }

        //         $employeeIds = $detailsData->pluck('employee_personal_id');

        //         $dailyAttendance = DB::table('daily_attendance_register')
        //             ->whereIn('employee_id', $employeeIds)
        //             ->whereBetween('attendance_date', [$startDateCycle, $endDateCycle])
        //             ->orderBy('employee_id')
        //             ->orderBy('attendance_date')
        //             ->get()
        //             ->groupBy('employee_id');

        //         $pdfData = [
        //             'details' => $detailsData,
        //             'dates' => $dates,
        //             'dailyAttendance' => $dailyAttendance,
        //             'dailyPCounts' => $dataFetched['dailyPCounts'] ?? [],
        //             'totalPayableDays' => $dataFetched['totalPayableDays'] ?? 0,
        //             'salaryData' => $dataFetched['salaryData'] ?? [],
        //             'totalOtHours' => $dataFetched['totalOtHours'] ?? 0,
        //             'page' => $pdfViewName,
        //             'is_pdf' => true,
        //         ];

        //         $pdf = PDF::loadView($pdfViewName, $pdfData)->setPaper('a1', 'landscape');
        //         $pdfContent = $pdf->output();

        //         $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Start_{$startDateCycle->format('Ymd')}_End_{$endDateCycle->format('Ymd')}_Attendance.pdf";

        //         $saved = Storage::disk('public')->put($s3Path, $pdfContent);

        //         if (!$saved) {
        //             return ['error' => "{$functionName}: Failed to save PDF to storage."];
        //         }

        //         $saveRequest = [
        //             'user_id'    => $userId,
        //             'company_id' => $companyId,
        //             'entity_id'  => $entityId,
        //             'branch_id'  => $branchId,
        //             'state_id'   => $stateId,
        //             'form_name'  => $stateWiseForm->html_form_name,
        //             'pdf_path'   => $s3Path,
        //             'month'      => $month,
        //             'year'       => $year,
        //         ];

        //         $saveResult = $this->savestateformpdf($saveRequest);

        //         if (!$saveResult) {
        //             return ['error' => "{$functionName}: Failed to save PDF metadata to database."];
        //         }

        //         return ['success' => true, 'message' => "{$functionName}: PDF generated and saved successfully."];
        //     }
        // }


       public function generateAttendancePdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
{
    $functionName = 'generateAttendancePdf';

    $attendanceData = AttendanceRegister::whereMonth('attendance_register.monthly_start_date', $month)
        ->whereYear('attendance_register.monthly_start_date', $year)
        ->where('attendance_register.is_active', 1)
        ->where('attendance_register.branch_entity_id', $branchId)
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
        ->where('company_branch.is_active', 1)
        ->select(
            'attendance_register.monthly_start_date',
            'attendance_register.monthly_end_date',
            'company_branch.branch_prefix'
        )
        ->groupBy(
            'attendance_register.monthly_start_date',
            'attendance_register.monthly_end_date',
            'company_branch.branch_prefix'
        )
        ->first(); // ✅ direct fetch
    if (!$attendanceData) {
        return ['error' => "{$functionName}: No attendance data found for this branch/month/year."];
    }

    $startDateCycle = Carbon::parse($attendanceData->monthly_start_date);
    $endDateCycle = Carbon::parse($attendanceData->monthly_end_date);
    $branchCode = $attendanceData->branch_prefix;

    $dataFetched = $this->AllPdfGenrationForms->fetchAttendanceData(
        'attendance',
        $branchId,
        $startDateCycle,
        $endDateCycle,
        $branchCode
    );

    if (empty($dataFetched) || empty($dataFetched['attendanceData'])) {
        return ['error' => "{$functionName}: No attendance data retrieved for this cycle."];
    }

    $detailsData = $dataFetched['attendanceData'];

    
    if ($detailsData->isEmpty()) {
        return ['error' => "{$functionName}: No attendance details found for this cycle."];
    }

    $stateWiseForm = StateWiseAllForms::where('state_id', $stateId)
        ->where('form_prefix', 'LIKE', '%AR%')
        ->where('is_active', 1)
        ->first();

    if (!$stateWiseForm) {
        return ['error' => "{$functionName}: No active state-wise attendance form found."];
    }

    $pdfViewName = "{$stateWiseForm->directory_name}.{$stateWiseForm->html_form_name}";
    if (!view()->exists($pdfViewName)) {
        return ['error' => "{$functionName}: View {$pdfViewName} does not exist."];
    }

    // Generate date range
    $dates = [];
    $tempDate = $startDateCycle->copy();
    while ($tempDate <= $endDateCycle) {
        $dates[] = $tempDate->format('d-m-Y');
        $tempDate->addDay();
    }

    $employeeIds = $detailsData->pluck('employee_personal_id');

    $dailyAttendance = DB::table('daily_attendance_register')
        ->whereIn('employee_id', $employeeIds)
        ->whereBetween('attendance_date', [$startDateCycle, $endDateCycle])
        ->orderBy('employee_id')
        ->orderBy('attendance_date')
        ->get()
        ->groupBy('employee_id');

    $pdfData = [
        'details' => $detailsData,
        'dates' => $dates,
        'dailyAttendance' => $dailyAttendance,
        'dailyPCounts' => $dataFetched['dailyPCounts'] ?? [],
        'totalPayableDays' => $dataFetched['totalPayableDays'] ?? 0,
        'salaryData' => $dataFetched['salaryData'] ?? [],
        'totalOtHours' => $dataFetched['totalOtHours'] ?? 0,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ];

    $pdf = PDF::loadView($pdfViewName, $pdfData)->setPaper('a1', 'landscape');
    $pdfContent = $pdf->output();

    $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Start_{$startDateCycle->format('Ymd')}_End_{$endDateCycle->format('Ymd')}_Attendance.pdf";

    Storage::disk('public')->put($s3Path, $pdfContent);

    return [
        'paths' => $s3Path,
        'form_name' => 'Attendance',
    ];
}


    public function generateadvanceAmount($companyId, $entityId, $branchId, $month, $year, $stateId, )
    {

        // Prepare the advance date
        $advanceDate = Carbon::createFromDate($year, $month)->format('Y-m');

        // Fetch the details data
        $detailsData = $this->AllPdfGenrationForms->advanceAmountData($branchId, $advanceDate);

        // Get the active form template for the specified state
        $stwa = StateWiseAllForms::where('state_id', $stateId)
            ->where('form_prefix', 'LIKE', '%AD%') // CL - Child Labour
            ->where('is_active', 1)
            ->first();

        if (!$stwa) {
            // Return error with a key
            return ['error' => 'No active advance form prefix found for this state.'];
        }

        // Generate the view name
        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        // Check if the blade view exists
        if (!view()->exists($pdfViewName)) {
            // Return error with a key
            return ['error' => "The view '{$pdfViewName}' does not exist."];
        }

        // Prepare the data for the PDF
        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        // Generate the PDF content
        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
            ->setPaper('a4', 'landscape')
            ->output();

        // Define the S3 path for the PDF
        $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/AdvanceAmount.pdf";

        // Upload the PDF to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

        // Check if the upload was successful
        if (!$uploadResult['success']) {
            // Return error with a key
            return ['error' => 'Failed to upload Advance Form PDF to S3 bucket.'];
        }

        // Insert a new record into the CompanyWiseBulkUpload table
        $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
            'company_id' => $companyId,
            'entity_id' => $entityId,
            'branch_id' => $branchId,
            'state_id' => $stateId,
            'document_type' => 'Advance',
            'month_year' => $year . '-' . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Check if the CompanyWiseBulkUpload was created successfully
        if (!$CompanyWiseBulkUpload) {
            // Return error with a key
            return ['error' => 'Failed to insert Advance Form PDF record into CompanyWiseBulkUpload.'];
        }
    }



        public function generateSuspension($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $functionName = 'generateSuspension';

            // Format suspension date (YYYY-MM)
            $suspensionDate = Carbon::createFromDate($year, $month)->format('Y-m');

            // Fetch suspension data
            $detailsData = $this->AllPdfGenrationForms->supensionData($branchId, $suspensionDate);
            $data = $detailsData->first();

            if ($data) {
                $detailsData = collect($detailsData);
                $data = ['details' => $detailsData];
            } else {
                $detailsnillData = $this->supensionNillData($branchId, $stateId);
                $detailsnillData = collect($detailsnillData);
                $data = ['details' => $detailsnillData];
            }

            // Fetch form info based on state and prefix
            $stwa = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%SF%') // SF - Suspension Form prefix
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return ['error' => "$functionName: No active suspension form prefix found for this state."];
            }

            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;
            $pdfViewName = "{$directory_name}.{$form_name}";

            if (!view()->exists($pdfViewName)) {
                return ['error' => "$functionName: The view '{$pdfViewName}' does not exist."];
            }

            // Prepare data for PDF
            $pdfData = array_merge($data, [
                'monthyear' => $suspensionDate,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ]);

            // Generate PDF content
            try {
                $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                    ->setPaper('a4', 'landscape')
                    ->output();
            } catch (\Exception $e) {
                return ['error' => "$functionName: Failed to generate PDF - " . $e->getMessage()];
            }

            // Define storage path (using 'public' disk)
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Suspension.pdf";

            // Save PDF content to storage
            $saved = Storage::disk('public')->put($s3Path, $pdfContent);
            if (!$saved) {
                return ['error' => "$functionName: Failed to save PDF to storage."];
            }

            // Save metadata in DB
            $saveRequest = [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'entity_id'  => $entityId,
                'branch_id'  => $branchId,
                'state_id'   => $stateId,
                'form_name'  => $form_name,
                'pdf_path'   => $s3Path,
                'month'      => $month,
                'year'       => $year,
            ];

            $saveResult = $this->savestateformpdf($saveRequest);

            if (!$saveResult) {
                return ['error' => "$functionName: Failed to save PDF metadata to database."];
            }

            return ['success' => true, 'message' => "$functionName: PDF generated and saved successfully."];
        }


    public function supensionNillData($branchId, $stateID)
    {
        return DB::table('company_branch')
            ->join('company_entity', 'company_branch.company_entity_id', '=', 'company_entity.company_entity_id')
            ->join('company', 'company.company_id', '=', 'company_entity.company_id')
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id') // Fixed alias issue
            ->select(
                'company.company_name',
                'company_branch.branch_address',
                'company_branch.location_code',
                'company_branch.emp_name',
                'states.state_name'
            )
            ->where('company_branch.branch_entity_id', $branchId)
            ->where('company_branch.branch_state_id', $stateID)
            ->get()
            ->map(function ($item) { // Fixed misplaced '->'
                return [
                    'company_name' => $item->company_name ?? 'No company name available',
                    'branch_address' => $item->branch_address ?? 'No branch name available',
                    'location_code' => $item->location_code ?? 'No location code available',
                    'state_name' => $item->state_name ?? 'No State available',
                    'emp_name' => $item->emp_name ?? 'No State available',

                ];
            });
    }


        public function generatematernitypdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $functionName = __FUNCTION__;

            // Fetch eligible female employees for the given branch and state
            $employees = DB::table('attendance_register')
                ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'attendance_register.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
                ->where('employee_personal_details.gender', 'Female')
                ->where('attendance_register.branch_entity_id', $branchId)
                ->where('company_branch.branch_state_id', $stateId)
                ->select('emp_company_table.employee_id')
                ->groupBy('emp_company_table.employee_id')
                ->get();

            if ($employees->isEmpty()) {
                return ['error' => "{$functionName}: No eligible female employees found for the given inputs."];
            }

            // Get the active maternity form template for the state
            $stwa = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%MF%')
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return ['error' => "{$functionName}: No active maternity form template found for this state."];
            }

            $formName = $stwa->html_form_name;
            $directoryName = $stwa->directory_name;
            $pdfViewName = "{$directoryName}.{$formName}";

            if (!view()->exists($pdfViewName)) {
                return ['error' => "{$functionName}: The view '{$pdfViewName}' does not exist."];
            }

            foreach ($employees as $employee) {
                $employeeId = $employee->employee_id;

                // Get individual employee details for maternity form
                $detailsData = $this->AllPdfGenrationForms->maternityFormData($branchId, $employeeId, $year, $stateId);

        if (empty($detailsData)) {
            // Skip employee if no data found
            continue;
        }

        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        // Generate PDF content
        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
            ->setPaper('a4', 'landscape')
            ->output();

        // Define storage path for this employee's maternity PDF
        $storagePath = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/{$employeeId}_maternityForm.pdf";

        // Save PDF content to storage
        $saved = Storage::disk('public')->put($storagePath, $pdfContent);
        if (!$saved) {
            return ['error' => "{$functionName}: Failed to save PDF to storage."];
        }

        // Prepare data to save in DB
        $request = [
            'user_id'    => $userId,
            'company_id' => $companyId,
            'entity_id'  => $entityId,
            'branch_id'  => $branchId,
            'state_id'   => $stateId,
            'form_name'  => $formName,
            'pdf_path'   => $storagePath,
            'month'      => $month,
            'year'       => $year,
        ];

        $saveResult = $this->savestateformpdf($request);
        if (!$saveResult) {
            return ['error' => "{$functionName}: Failed to save PDF metadata to database."];
        }
    }

    return ['success' => true, 'message' => "{$functionName}: PDF(s) generated and saved successfully."];
}

public function storestateform($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
{
    DB::table('state_form_pdfs')->insert([
        'user_id'     => $userId,
        'company_id'  => $companyId,
        'entity_id'   => $entityId,
        'branch_id'   => $branchId,
        'state_id'    => $stateId,
        'form_name'   => 'Your Form Name Here',  // Replace dynamically if needed
        'pdf_path'    => 'path/to/pdf/file.pdf', // Replace with actual path
        'month'       => $month,
        'year'        => $year,
        'created_at'  => Carbon::now(),
        'updated_at'  => Carbon::now(),
    ]);
}


    // public function generateCompliancePdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
    //     {
    //         $functionName = 'generateCompliancePdf';
    //         $month_year = $year . '-' . sprintf('%02d', $month);

    //         // Fetch compliance data
    //         $detailsData = $this->EaseCompliancePdfController->fetchPayData($branchId, $month_year, $stateId);
    //         // dd( $detailsData );
    //         if ($detailsData->isEmpty()) {
    //             return ['error' => "{$functionName}: No form data EaseCompliancePdf available for the given parameters."];
    //         }


    //         // Fetch active form details
    //         $stwa = StateWiseAllForms::where('state_id', $stateId)
    //             ->where('form_prefix', 'LIKE', '%EC%')
    //             ->where('is_active', 1)
    //             ->first();

    //         if (!$stwa) {
    //             return ['error' => "{$functionName}: No active EaseCompliancePdf forms found for this state."];
    //         }

    //         $form_name = $stwa->html_form_name;
    //         $directory_name = $stwa->directory_name;
    //         $pdfViewName = "{$directory_name}.{$form_name}";

    //         if (!view()->exists($pdfViewName)) {
    //             return ['error' => "{$functionName}: The view '{$pdfViewName}' EaseCompliancePdf does not exist."];
    //         }

    //         $pdfData = [
    //             'details' => $detailsData,
    //             'page' => $pdfViewName,
    //             'is_pdf' => true,
    //         ];

    //         $pdfContent = PDF::loadView($pdfViewName, $pdfData)
    //             ->setPaper('a2', 'landscape')
    //             ->output();

    //         $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/EaseOfCompliances.pdf";

    //         $saved = Storage::disk('public')->put($s3Path, $pdfContent);
    //         if (!$saved) {
    //             return ['error' => "{$functionName}: Failed to save PDF to storage."];
    //         }

    //         // Prepare data to save in DB
    //         $request = [
    //             'user_id'    => $userId,
    //             'company_id' => $companyId,
    //             'entity_id'  => $entityId,
    //             'branch_id'  => $branchId,
    //             'state_id'   => $stateId,
    //             'form_name'  => $form_name,
    //             'pdf_path'   => $s3Path,
    //             'month'      => $month,
    //             'year'       => $year,
    //         ];

    //         $saveResult = $this->savestateformpdf($request);
    //         if (!$saveResult) {
    //             return ['error' => "{$functionName}: Failed to save PDF metadata to database."];
    //         }

    //         return ['success' => true, 'message' => "{$functionName}: PDF generated and saved successfully."];
    //     }




            
        // In PdfGeneratorController.php
        public function generateCompliancePdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $month_year = $year . '-' . sprintf('%02d', $month);

            $detailsData = app(\App\Http\Controllers\EaseCompliancePdfController::class)
                ->fetchPayData($branchId, $month_year, $stateId);

            if ($detailsData->isEmpty()) {
                return ['error' => "No form data available"];
            }

            $stwa = \App\Models\StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%EC%')
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return ['error' => "No active forms found"];
            }

            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;
            $pdfViewName = "{$directory_name}.{$form_name}";

            if (!view()->exists($pdfViewName)) {
                return ['error' => "View {$pdfViewName} does not exist"];
            }

            $pdfData = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];

            $pdfContent = \PDF::loadView($pdfViewName, $pdfData)
                ->setPaper('a2', 'landscape')
                ->output();

            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/EaseOfCompliances.pdf";

            \Storage::disk('public')->put($s3Path, $pdfContent);

            return [
                'path' => $s3Path,
                'form_name' => $form_name
            ];
        }


        public function savestateformpdf($request)
        {
            $existing = StateFormPdf::where('user_id', $request['user_id'])
                ->where('company_id', $request['company_id'])
                ->where('entity_id', $request['entity_id'])
                ->where('branch_id', $request['branch_id'])
                ->where('state_id', $request['state_id'])
                ->where('form_name', $request['form_name'])
                ->where('month', $request['month'])
                ->where('year', $request['year'])
                ->first();

            if ($existing) {
                // Update existing record
                $existing->pdf_path = $request['pdf_path'];
                $existing->updated_at = now();
                return $existing->save();
            } else {
                // Create new record
                $created = StateFormPdf::create([
                    'user_id'    => $request['user_id'],
                    'company_id' => $request['company_id'],
                    'entity_id'  => $request['entity_id'],
                    'branch_id'  => $request['branch_id'],
                    'state_id'   => $request['state_id'],
                    'form_name'  => $request['form_name'],
                    'pdf_path'   => $request['pdf_path'],
                    'month'      => $request['month'],
                    'year'       => $request['year'],
                ]);

                return $created ? true : false;
            }
        }



    public function generateFormB($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
    {
        // Step 1: Fetch all required data for Form B
        $detailsData = $this->AllPdfGenrationForms->fetchFormBData($branch, $year);
        // Step 2: Validate that 'pay_register_details' is available and is a Collection
        if (
            !isset($detailsData['pay_register_details']) ||
            !$detailsData['pay_register_details'] instanceof \Illuminate\Support\Collection
        ) {
            return ['error' => 'Missing or invalid pay register details.'];
        }

        // Step 3: Ensure the first item has an 'id' field (used for state validation)
        $firstItem = $detailsData['pay_register_details']->first();
        if (!$firstItem || !isset($firstItem->id)) {
            return ['error' => 'Invalid data structure: missing ID in pay register entry.'];
        }


        // Step 4: Retrieve active Form B definition for the given state
        $formDetails = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', 'LIKE', '%QF%') // Assuming QF is for Form B
            ->where('is_active', 1)
            ->first();

        if (!$formDetails) {
            return ['error' => 'No active Form B found for this state.'];
        }

        // Step 5: Prepare view name
        $pdfViewName = "{$formDetails->directory_name}.{$formDetails->html_form_name}";
        if (!view()->exists($pdfViewName)) {
            return ['error' => "PDF view '{$pdfViewName}' not found."];
        }

        // Step 6: Set up data for the PDF view
        $pdfData = [
            'payRegisterDetails' => $detailsData['pay_register_details'],
            'totals' => $detailsData['totals'] ?? [],
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        // Step 7: Generate PDF content

        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
            ->setPaper('a4', 'landscape')
            ->output();

        // Step 8: Define the S3 path for the PDF
        $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/FORMB.pdf";

        // Step 9: Upload the PDF content to S3

        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);


        // Step 10: Check if the upload was successful
        if ($uploadResult['success']) {
            // Step 11: Insert a new record into the CompanyWiseBulkUpload table

            $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                'company_id' => $company,
                'entity_id' => $entity,
                'branch_id' => $branch,
                'state_id' => $state_id,
                'document_type' => 'FormB',
                'month_year' => $year . '-' . sprintf('%02d', $month),
                'document_file_path' => $s3Path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!$CompanyWiseBulkUpload) {
                return ['error' => 'Failed to create Form B CompanyWiseBulkUpload record.'];

            }
        } else {
            // Handle the upload failure
            return ['error' => 'Failed to upload Form B to S3.'];
        }
    }

        public function generatelwfpdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $functionName = __FUNCTION__;

            // Fetch LWF form data
            $detailsData = $this->AllPdfGenrationForms->lwfFormData($branchId, $year, $month, $stateId);

            if (empty($detailsData) || count($detailsData) == 0) {
                return ['error' => "{$functionName}: No LWF form data found for the given inputs."];
            }

            // Fetch the active LWF form details for the state
            $stwa = StateWiseAllForms::where('state_id', $stateId)
                ->where(function ($query) {
                    $query->where('form_prefix', 'LIKE', '%LW%')
                        ->orWhere('form_prefix', 'LIKE', '%LJ%');
                })
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return ['error' => "{$functionName}: No active LWF FormB found for this state."];
            }

            // Construct PDF view name
            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;
            $pdfViewName = "{$directory_name}.{$form_name}";

            // Validate if the view exists
            if (!view()->exists($pdfViewName)) {
                return ['error' => "{$functionName}: The view '{$pdfViewName}' does not exist."];
            }

            // Prepare data for PDF
            $pdfData = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];

            // Generate PDF content
            $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                ->setPaper('a4', 'landscape')
                ->output();

            // Define storage path
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/FormALWF.pdf";

            // Save PDF to storage disk (change 'public' if needed)
            $saved = Storage::disk('public')->put($s3Path, $pdfContent);

            if (!$saved) {
                return ['error' => "{$functionName}: Failed to save PDF to storage."];
            }

            // Prepare metadata to save in DB
            $saveRequest = [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'entity_id'  => $entityId,
                'branch_id'  => $branchId,
                'state_id'   => $stateId,
                'form_name'  => $form_name,
                'pdf_path'   => $s3Path,
                'month'      => $month,
                'year'       => $year,
            ];

            // Save metadata record (adjust savestateformpdf method as needed)
            $saveResult = $this->savestateformpdf($saveRequest);

            if (!$saveResult) {
                return ['error' => "{$functionName}: Failed to save PDF metadata to database."];
            }

            return ['success' => true, 'message' => "{$functionName}: PDF generated and saved successfully."];
        }

        public function generateWorkmen($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $functionName = __FUNCTION__;

            // Format month-year as Y-m for querying
            $monthYear = Carbon::createFromDate($year, $month)->format('Y-m');

            // Fetch workmen data - make sure this controller property exists and is injected
            $detailsData = $this->WorkmenForm1Controller->workmenData($branchId, $monthYear, $stateId);

            $detailsData = collect($detailsData);

            if ($detailsData->isEmpty()) {
                return ['error' => "{$functionName}: No records found for the given date range."];
            }

            // Fetch active form for Workmen by state
            $stateWiseForm = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%WM%')
                ->where('is_active', 1)
                ->first();

            if (!$stateWiseForm) {
                return ['error' => "{$functionName}: No active forms with Workmen prefix found for this state."];
            }

            $formName = $stateWiseForm->html_form_name;
            $directoryName = $stateWiseForm->directory_name;
            $pdfViewName = "{$directoryName}.{$formName}";

            if (!view()->exists($pdfViewName)) {
                return ['error' => "{$functionName}: The view '{$pdfViewName}' does not exist."];
            }

            // Prepare data for PDF
            $pdfData = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];

            // Generate PDF content
            $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                ->setPaper('a4', 'landscape')
                ->output();

            // Define storage path - change 'public' disk or any other local disk you use
            $storageDisk = 'public'; // change this to your local disk if needed
            $storagePath = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/WorkmenForm1.pdf";

            // Save PDF to storage
            $saved = Storage::disk($storageDisk)->put($storagePath, $pdfContent);

            if (!$saved) {
                return ['error' => "{$functionName}: Failed to save PDF to storage."];
            }

            // Save metadata to DB
            $saveRequest = [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'entity_id'  => $entityId,
                'branch_id'  => $branchId,
                'state_id'   => $stateId,
                'form_name'  => $stateWiseForm->html_form_name,
                'pdf_path'   => $storagePath,
                'month'      => $month,
                'year'       => $year,
            ];

            $saveResult = $this->savestateformpdf($saveRequest);

            if (!$saveResult) {
                return ['error' => "{$functionName}: Failed to save PDF metadata to database."];
            }

            return ['success' => true, 'message' => "{$functionName}: PDF generated and saved successfully."];
        }

          

   public function generatenfpdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
{
    $functionName = __FUNCTION__;

    // Fetch the required data for NF form
    $detailsData = $this->AllPdfGenrationForms->nfFormData($branchId, $year, $month, $stateId);

    if (empty($detailsData)) {
        return ['error' => "{$functionName}: No data found to generate NFH form."];
    }

    // Fetch the active form template for NFH
    $stateWiseForm = StateWiseAllForms::where('state_id', $stateId)
        ->where('form_prefix', 'LIKE', '%NF%')
        ->where('is_active', 1)
        ->first();

    if (!$stateWiseForm) {
        return ['error' => "{$functionName}: No active NFH form prefix found for this state."];
    }

    $formName = $stateWiseForm->html_form_name;
    $directoryName = $stateWiseForm->directory_name;
    $pdfViewName = "{$directoryName}.{$formName}";

    if (!view()->exists($pdfViewName)) {
        return ['error' => "{$functionName}: The view '{$pdfViewName}' does not exist."];
    }

    // Prepare data for the PDF view
    $pdfData = [
        'details' => $detailsData,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ];

    // Generate the PDF content
    $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a4', 'landscape')
        ->output();

    // Define the S3 path for storage
    $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/NFHForm.pdf";

    // Save to S3 or local/public disk
    $saved = Storage::disk('s3')->put($s3Path, $pdfContent); // Change 's3' to 'public' if saving locally

    if (!$saved) {
        return ['error' => "{$functionName}: Failed to save PDF to storage."];
    }

    // Save metadata to DB
    $saveRequest = [
        'user_id'    => $userId,
        'company_id' => $companyId,
        'entity_id'  => $entityId,
        'branch_id'  => $branchId,
        'state_id'   => $stateId,
        'form_name'  => $stateWiseForm->html_form_name,
        'pdf_path'   => $s3Path,
        'month'      => $month,
        'year'       => $year,
    ];

    $saveResult = $this->savestateformpdf($saveRequest);

    if (!$saveResult) {
        return ['error' => "{$functionName}: Failed to save PDF metadata to database."];
    }

    return ['success' => true, 'message' => "{$functionName}: PDF generated and saved successfully."];
}


        public function generatePayRegPdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $functionName = __FUNCTION__; // Automatically get the current function name

            // Fetch pay cycles for the given month, year, branch
            $payCycles = PayRegister::whereMonth('pay_register.monthly_start_date', $month)
                ->whereYear('pay_register.monthly_start_date', $year)
                ->where('pay_register.is_active', 1)
                ->where('pay_register.branch_entity_id', $branchId)
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
                ->select('pay_register.monthly_start_date', 'pay_register.monthly_end_date', 'company_branch.branch_prefix')
                ->groupBy('pay_register.monthly_start_date', 'pay_register.monthly_end_date', 'company_branch.branch_prefix')
                ->get();

            if ($payCycles->isEmpty()) {
                return ['error' => 'Pay Register No pay cycles found for the given input.'];
            }

            foreach ($payCycles as $cycle) {
                $startDate = Carbon::parse($cycle->monthly_start_date);
                $endDate = Carbon::parse($cycle->monthly_end_date);
                $branchPrefix = $cycle->branch_prefix;

                // Fetch pay register data
                $regData = collect($this->AllPdfGenrationForms->fetchPayData('payreg', $branchId, $startDate, $endDate, $branchPrefix));

                if ($regData->isEmpty()) {
                    return ['error' => "{$functionName}: Pay Register no data found."];
                }

            $formInfo = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%PR%')
                ->where('is_active', 1)
                ->first();

            if (!$formInfo) {
                return ['error' => "$functionName: No active OT form prefix found for this state."];
            }

            // Step 3: Prepare view and data for PDF
            $pdfViewName = "{$formInfo->directory_name}.{$formInfo->html_form_name}";

                // Generate list of dates in the pay cycle
                $dates = [];
                $temp = clone $startDate;
                while ($temp <= $endDate) {
                    $dates[] = $temp->format('d-m-Y');
                    $temp->addDay();
                }

                // Generate PDF content
                $pdfContent = PDF::loadView($pdfViewName, [
                    'details' => $regData,
                    'dates' => $dates,
                    'page' => $pdfViewName,
                    'is_pdf' => true,
                ])->setPaper('a1', 'landscape')->output();

                // Define storage path (adjust if using S3 or local storage)
                $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Start_{$startDate->format('Ymd')}End{$endDate->format('Ymd')}_payreg.pdf";

            
            // Step 6: Save PDF content to storage
            $saved = Storage::disk('public')->put($s3Path, $pdfContent);
            if (!$saved) {
                return ['error' => "$functionName: Failed to save PDF to storage."];
            }

            // Step 7: Save metadata in DB
            $saveRequest = [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'entity_id'  => $entityId,
                'branch_id'  => $branchId,
                'state_id'   => $stateId,
                'form_name'  => $formInfo->html_form_name,
                'pdf_path'   => $s3Path,
                'month'      => $month,
                'year'       => $year,
            ];

            $saveResult = $this->savestateformpdf($saveRequest);

            if (!$saveResult) {
                return ['error' => "$functionName: Failed to save PDF metadata to database."];
            }

            return ['success' => true, 'message' => "$functionName: PDF generated and saved successfully."];
        }
        }



    public function generateOtPdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
{
    $functionName = 'generateOtPdf';

    // Step 1: Fetch OT form data
    $detailsData = $this->AllPdfGenrationForms->otFormData($branchId, $year, $month, $stateId);

    // Step 2: Get form info from the StateWiseAllForms table
    $formInfo = StateWiseAllForms::where('state_id', $stateId)
        ->where('form_prefix', 'LIKE', '%OT%')
        ->where('is_active', 1)
        ->first();

    if (!$formInfo) {
        return ['error' => "$functionName: No active OT form prefix found for this state."];
    }

    // Step 3: Prepare view and data for PDF
    $pdfViewName = "{$formInfo->directory_name}.{$formInfo->html_form_name}";

    $pdfData = [
        'details' => $detailsData,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ];

    // Step 4: Generate PDF content
    try {
        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
            ->setPaper('a3', 'landscape')
            ->output();
    } catch (\Exception $e) {
        return ['error' => "$functionName: Failed to generate PDF - " . $e->getMessage()];
    }

    // Step 5: Define storage path (using 'public' disk here)
    $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/OTForm.pdf";

    // Step 6: Save PDF content to storage
    $saved = Storage::disk('public')->put($s3Path, $pdfContent);
    if (!$saved) {
        return ['error' => "$functionName: Failed to save PDF to storage."];
    }

    // Step 7: Save metadata in DB
    $saveRequest = [
        'user_id'    => $userId,
        'company_id' => $companyId,
        'entity_id'  => $entityId,
        'branch_id'  => $branchId,
        'state_id'   => $stateId,
        'form_name'  => $formInfo->html_form_name,
        'pdf_path'   => $s3Path,
        'month'      => $month,
        'year'       => $year,
    ];

    $saveResult = $this->savestateformpdf($saveRequest);

    if (!$saveResult) {
        return ['error' => "$functionName: Failed to save PDF metadata to database."];
    }

    return ['success' => true, 'message' => "$functionName: PDF generated and saved successfully."];
}




    public function generateFormUpdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
    {

        // Fetching the form data
        $collectedData = $this->AllPdfGenrationForms->formUData($state_id, $branch, $year);

        // Fetching holiday count from the database
        $holidayCount = DB::table('company_holidays_list')
            ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
            ->where('company_holidays_list.branch_id', $branch)
            ->where('company_holidays_list.is_active', 1)
            ->whereYear('master_holidays.date', $year)
            ->count();

        // Total number of holidays
        $totalHolidays = $holidayCount;

        // Determine if the year is a leap year
        $isLeapYear = Carbon::createFromDate($year, 1, 1)->isLeapYear();
        $totalDays = $isLeapYear ? 366 : 365;

        // Initialize counters for weekends
        $totalSundays = 0;
        $totalSaturdays = 0;
        $sundays = [];
        $saturdays = [];

        // Loop through each month to calculate Sundays and Saturdays
        for ($month = 1; $month <= 12; $month++) {
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = Carbon::createFromDate($year, $month, $day);
                $dayName = $date->format('l');

                // Check if the day is a Sunday or Saturday
                if ($dayName == 'Sunday') {
                    $totalSundays++;
                    $sundays[] = $date->format('Y-m-d');
                } elseif ($dayName == 'Saturday') {
                    $totalSaturdays++;
                    $saturdays[] = $date->format('Y-m-d');
                }
            }
        }



        // Fetch all holiday dates for the given branch and year
        $holidayDates = DB::table('company_holidays_list')
            ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
            ->where('company_holidays_list.branch_id', $branch)
            ->where('company_holidays_list.is_active', 1)
            ->whereYear('master_holidays.date', $year)
            ->pluck('master_holidays.date')
            ->map(fn($date) => Carbon::parse($date)->toDateString())
            ->toArray();


        // Calculate working days (excluding weekends and holidays)
        $workingDays = [];
        for ($dayNumber = 0; $dayNumber < $totalDays; $dayNumber++) {
            $date = Carbon::createFromDate($year, 1, 1)->addDays($dayNumber);

            if (!in_array($date->toDateString(), $holidayDates) && !$date->isWeekend()) {
                $workingDays[] = $date->format('Y-m-d');
            }
        }

        $totalWorkingDays = count($workingDays);
        $totalNonWorkingDays = $totalDays - $totalWorkingDays;

        // Initialize counters for total absences for the year
        $totalMaleAbsencesYear = 0;
        $totalFemaleAbsencesYear = 0;

        $total_male_ot = 0;
        $total_female_ot = 0;

        // Merging Payroll and Attendance Data
        $mergedData = [];

        foreach ($collectedData['payrollData'] as $month => $monthData) {
            foreach ($monthData as $day => $payroll) {
                $attendance = $collectedData['attendanceData'][$month][$day] ?? null;

                // If attendance data exists, track male and female absences separately
                if ($attendance) {
                    // Add male and female absences for the current day to the yearly total
                    $totalMaleAbsencesYear += $attendance['totalMaleAbsences'] ?? 0;
                    $totalFemaleAbsencesYear += $attendance['totalFemaleAbsences'] ?? 0;
                    $total_male_ot += $attendance['total_male_ot'] ?? 0;
                    $total_female_ot += $attendance['total_female_ot'] ?? 0;
                }

                $maternityBenefitmGSSum = $collectedData['maternityBenefitmGSSum'][$month] ?? 0;

                // Merging payroll and attendance data for each day
                $mergedData[$month][$day] = [
                    'total_male_count' => $payroll['total_male_count'] ?? 0,
                    'total_female_count' => $payroll['total_female_count'] ?? 0,
                    'total_male_earned_wages' => $payroll['total_male_earned_wages'] ?? 0,
                    'total_female_earned_wages' => $payroll['total_female_earned_wages'] ?? 0,
                    'total_attendance_male' => $attendance['total_male_count'] ?? 0,
                    'total_attendance_female' => $attendance['total_female_count'] ?? 0,
                    'total_attendance_records' => $attendance['total_records'] ?? 0,
                    'total_payroll_records' => $payroll['total_records'] ?? 0,
                    'maternity_sum' => $maternityBenefitmGSSum,
                    'details' => $payroll['details'] ?? collect(),
                    'main_attendance_male' => $attendance['main_male_attendance'] ?? 0,
                    'main_attendance_female' => $attendance['main_female_attendance'] ?? 0,


                ];
            }
        }

        // Ensure Attendance records not in Payroll are included
        foreach ($collectedData['attendanceData'] as $month => $monthData) {
            foreach ($monthData as $day => $attendance) {
                // If attendance is not in merged data, add it
                if (!isset($mergedData[$month][$day])) {
                    $mergedData[$month][$day] = [
                        'total_male_count' => 0,
                        'total_female_count' => 0,
                        'total_male_earned_wages' => 0,
                        'total_female_earned_wages' => 0,
                        'total_attendance_male' => $attendance['total_male_count'] ?? 0,
                        'total_attendance_female' => $attendance['total_female_count'] ?? 0,
                        'total_attendance_records' => $attendance['total_records'] ?? 0,
                        'total_payroll_records' => 0,
                        'maternity_sum' => 0,
                        'details' => $attendance['details'] ?? collect(),
                        'main_attendance_male' => $attendance['main_male_attendance'] ?? 0,
                        'main_attendance_female' => $attendance['main_female_attendance'] ?? 0,
                    ];

                    // Add to total absences
                    $totalMaleAbsencesYear += $attendance['totalMaleAbsences'] ?? 0;
                    $totalFemaleAbsencesYear += $attendance['totalFemaleAbsences'] ?? 0;

                    // Add to total absences
                    $total_male_ot += $attendance['total_male_ot'] ?? 0;
                    $total_female_ot += $attendance['total_female_ot'] ?? 0;
                }
            }
        }
        $finalDeductions = $collectedData['finalDeductions'];
        $contractorLabourData = $collectedData['contractorLabourData'];
        $finalSuspendedandCompensationData = $collectedData['finalSuspendedandCompensationData'];
        $payrollDataonlyforearned = $collectedData['payrollDataonlyforearned'];
        $womenworkers160daysAfter = $collectedData['womenworkers160daysAfter'];
        $dischargedDismissedWomenWorkersCount = $collectedData['dischargedDismissedWomenWorkersCount'];
        $AdditionalLeaveANDMaternitybenefitpaid = $collectedData['AdditionalLeaveANDMaternitybenefitpaid'];
        $Establishmentdetails = $collectedData['Establishmentdetails'];


        $pdfData = [
            'Establishmentdetails' => $Establishmentdetails,
            'AdditionalLeaveANDMaternitybenefitpaid' => $AdditionalLeaveANDMaternitybenefitpaid,
            'womenworkers160daysAfter' => $womenworkers160daysAfter,
            'dischargedDismissedWomenWorkersCount' => $dischargedDismissedWomenWorkersCount,
            'payrollDataonlyforearned' => $payrollDataonlyforearned,
            'finalSuspendedandCompensationData' => $finalSuspendedandCompensationData,
            'finalDeductions' => $finalDeductions,
            'contractorLabourData' => $contractorLabourData,
            'mergedData' => $mergedData,
            'year' => $year,
            'totalMaleAbsencesYear' => $totalMaleAbsencesYear,
            'totalFemaleAbsencesYear' => $totalFemaleAbsencesYear,
            'total_male_ot' => $total_male_ot,
            'total_female_ot' => $total_female_ot,
            'totalDays' => $totalDays,
            'totalSundays' => $totalSundays,
            'totalSaturdays' => $totalSaturdays,
            'totalWorkingDays' => $totalWorkingDays,
            'totalHolidays' => $totalHolidays,
            'page' => 'pdfFormate.pdfformU',
            'is_pdf' => true,
        ];


        $pdfContent = PDF::loadView('pdfFormate.pdfformU', $pdfData)
            ->setPaper('a2', 'landscape')
            ->output();
        // Define the S3 path for the PDF
        $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/year_{$year}/KAFormU.pdf";

        // Upload the PDF content to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

        // Check if the upload was successful
        if ($uploadResult['success']) {
            // Insert a new record into the CompanyWiseBulkUpload table
            $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                'company_id' => $company,
                'entity_id' => $entity,
                'branch_id' => $branch,
                'state_id' => $state_id,
                'document_type' => 'KAFormU',
                'month_year' => $year,
                'document_file_path' => $s3Path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if (empty($CompanyWiseBulkUpload)) {
                return ['error' => 'Failed to fetch CompanyWiseBulkUpload from generateformUpdf.'];
            }

        } else {
            // Handle the upload failure
            return ['error' => 'Failed to upload to S3 in generateformUpdf.'];
        }

        // Generate the PDF

    }


    public function generateForFormTNFUDate($companyId, $entityId, $branchId, $month, $year, $stateId,$user)
    {


        // First query to fetch the state-wise form along with state_name
        $stateWiseForm = StateWiseAllForms::join('states', 'states.id', '=', 'state_wise_forms.state_id')
            ->where('state_wise_forms.state_id', $stateId)
            ->where('state_wise_forms.form_prefix', 'LIKE', '%FU%')
            ->where('state_wise_forms.is_active', 1)
            ->select('state_wise_forms.*', 'states.state_name') // Fetch form and state_name
            ->first();

        if (!$stateWiseForm) {
            return back()->withErrors(['error' => 'No active forms FormU prefix found for this state.']);
        }

        // Extract form details
        $formName = $stateWiseForm->html_form_name;
        $directoryName = $stateWiseForm->directory_name;
        $pdfViewName = "{$directoryName}.{$formName}";
        $stateName = $stateWiseForm->state_name;

        if (!$pdfViewName) {
            return ['error' => "No matching form found IN {$stateName}."];
        }

        // Fetch data for Tamil Nadu-specific forms
        $fhedcData = $this->AllPdfGenrationForms->getDetailsTNFU($stateWiseForm->form_prefix, $branchId, $year, $stateId);


        // Prepare data for PDF generation
        $data = [
            'page' => $pdfViewName,
            'FHEDCData' => $fhedcData->toArray(),
            'is_pdf' => true,
        ];

        // Generate PDF content
        $pdfContent = PDF::loadView($pdfViewName, $data)
            ->setPaper('a2', 'landscape')
            ->output();

        // Construct the S3 path
        $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/year_{$year}/{$stateWiseForm->form_prefix}FormU.pdf";

        // Upload the PDF to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

        if (!$uploadResult['success']) {
            return ['error' => ' generateForFormTNFU Failed to upload the PDF to S3  .'];
        }

        // Save the upload record in the database
        $bulkUploadRecord = CompanyWiseBulkUpload::create([
            'company_id' => $companyId,
            'entity_id' => $entityId,
            'branch_id' => $branchId,
            'state_id' => $stateId,
            'document_type' => "{$stateWiseForm->form_prefix}FormU",
            'month_year' => $year,
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$bulkUploadRecord) {
            return ['error' => ' generateForFormTNFU Failed to save the CompanyWiseBulkUpload record.'];
        }

    }




    public function generateAccidentRegister($companyId, $entityId, $branchId, $month, $year, $stateId,$user)
    {

        $monthYear = Carbon::createFromDate($year, $month)->format('Y-m');

        // Fetch accident data
        $accidentData = $this->AccidentController->accidentData($branchId, $monthYear);


        $firstEntry = $accidentData->first();
        // Fetch the appropriate state form configuration
        $formConfig = StateWiseAllForms::where('state_id', $stateId)
            ->where('form_prefix', 'LIKE', '%AAC%')
            ->where('is_active', 1)
            ->first();

        if (!$formConfig) {
            return ['error' => 'No active accident form prefix found for the selected state.'];
        }

        $formName = $formConfig->html_form_name;
        $directoryName = $formConfig->directory_name;
        $pdfView = "{$directoryName}.{$formName}";

        if (!view()->exists($pdfView)) {
            return ['error' => "PDF template view not found: {$pdfView}"];
        }

        // Prepare PDF data
        $pdfData = [
            'details' => collect($accidentData),
            'page' => $pdfView,
            'is_pdf' => true,
        ];

        // Generate PDF content
        $pdfContent = PDF::loadView($pdfView, $pdfData)
            ->setPaper('a3', 'landscape')
            ->output();

        // Define S3 file path
        $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Accident.pdf";

        // Upload PDF to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

        if (!$uploadResult['success']) {
            return ['error' => 'Failed to upload the Accident PDF to the S3 bucket.'];
        }

        // Log the upload
        $uploadLog = CompanyWiseBulkUpload::create([
            'company_id' => $companyId,
            'entity_id' => $entityId,
            'branch_id' => $branchId,
            'state_id' => $stateId,
            'document_type' => 'Accident',
            'month_year' => "{$year}-" . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$uploadLog) {
            return ['error' => 'Failed to log the Accident PDF upload in the database.'];
        }

    }


    public function generateLeaveRegisterFormH($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
    {
        // Query to fetch all eligible female employees
        $employees = DB::table('attendance_register')
            ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'attendance_register.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->leftJoin('maternity_benefit', 'maternity_benefit.employee_id', '=', 'attendance_register.employee_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('attendance_register.branch_entity_id', $branch)
            ->where('company_branch.branch_state_id', $state_id)
            ->select('emp_company_table.employee_id')
            ->groupBy('emp_company_table.employee_id')
            ->get();

        if ($employees->isEmpty()) {
            return ['error' => 'No female employees found for Leave formH in this branch and state.'];
        }

        // Get the active form template
        $stwa = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', 'LIKE', '%KALH%')
            ->where('is_active', 1)
            ->first();

        if (!$stwa) {
            return ['error' => 'No active Leave formH forms found for this state.'];
        }

        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        if (!view()->exists($pdfViewName)) {
            return ['error' => "The view '{$pdfViewName}' does not exist."];
        }

        foreach ($employees as $employee) {
            $employeeId = $employee->employee_id;

            // Get individual employee details for the maternity form
            $detailsData = $this->LeaveRegisterController->fetchLeaveRegister($branch, $employeeId, $year);

            if ($detailsData->isEmpty()) {
                return ['error' => "No Leave formH form data found for employee ID {$employeeId}."];
            }

            $pdfData = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];
            // Generate the PDF content
            $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                ->setPaper('a3', 'landscape')
                ->output();

            // Define the S3 path for the PDF
            $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/year_{$year}/{$employeeId}_LeaveFormH.pdf";

            // Upload the PDF content to S3
            $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

            if ($uploadResult['success']) {
                // Insert a new record into the CompanyWiseBulkUpload table
                $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                    'company_id' => $company,
                    'entity_id' => $entity,
                    'branch_id' => $branch,
                    'state_id' => $state_id,
                    'document_type' => 'Leave FormH',
                    'month_year' => $year,
                    'document_file_path' => $s3Path,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (!$CompanyWiseBulkUpload) {
                    return ['error' => 'Failed to insert Leave formH data into CompanyWiseBulkUpload table.'];
                }

            } else {
                return ['error' => 'Failed to upload Leave formH form PDF to S3.'];
            }
        }

    }

    public function generateLeaveRegisterFormF($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
    {
        // Query to fetch all eligible female employees
        $employees = DB::table('attendance_register')
            ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'attendance_register.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->leftJoin('maternity_benefit', 'maternity_benefit.employee_id', '=', 'attendance_register.employee_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('attendance_register.branch_entity_id', $branch)
            ->where('company_branch.branch_state_id', $state_id)
            ->select('emp_company_table.employee_id')
            ->groupBy('emp_company_table.employee_id')
            ->get();

        // Get the active form template
        $stwa = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', 'LIKE', '%KALR%')
            ->where('is_active', 1)
            ->first();

        if (!$stwa) {
            return ['error' => 'No active Leave formF forms found for this state.'];
        }

        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        if (!view()->exists($pdfViewName)) {
            return ['error' => "The view '{$pdfViewName}' does not exist."];
        }

        foreach ($employees as $employee) {
            $employeeId = $employee->employee_id;

            // Get individual employee details for the maternity form
            $detailsData = $this->LeaveRegisterController->fetchLeaveRegister($branch, $employeeId, $year);

            if ($detailsData->isEmpty()) {
                return ['error' => "No Leave formF form data found for employee ID {$employeeId}."];
            }

            $pdfData = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];
            // Generate the PDF content
            $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                ->setPaper('a3', 'landscape')
                ->output();

            // Define the S3 path for the PDF
            $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/year_{$year}/{$employeeId}_LeaveFormF.pdf";

            // Upload the PDF content to S3
            $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

            if ($uploadResult['success']) {
                // Insert a new record into the CompanyWiseBulkUpload table
                $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                    'company_id' => $company,
                    'entity_id' => $entity,
                    'branch_id' => $branch,
                    'state_id' => $state_id,
                    'document_type' => 'Leave FormF',
                    'month_year' => $year,
                    'document_file_path' => $s3Path,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (!$CompanyWiseBulkUpload) {
                    return ['error' => 'Failed to insert Leave formF data into CompanyWiseBulkUpload table.'];
                }

            } else {
                return ['error' => 'Failed to upload Leave formF form PDF to S3.'];
            }
        }

    }

// public function generateLeaveRegisterFormX($companyId, $entityId, $branchId, $month, $year, $stateId, $user)
// {
//     $functionName = 'generateLeaveRegisterFormX';

//     // Fetch Attendance Data for the entire year or selected months
//     $detailsData = $this->LeaveRegisterController->fetchLeaveRegisterFormX($branchId, $year, $month);
//     if (empty($detailsData)) {
//         return ['error' => "{$functionName}: No records found for the given date range."];
//     }

//     $detailsData = collect($detailsData);

//     // Get the month name from the month number using Carbon
//     $monthName = Carbon::createFromFormat('m', $month)->format('F');

//     // Filter detailsData to only include data for the selected month
//     $filteredDetailsData = $detailsData->only([$monthName]);

//     // Safely get the first employee from the selected month's data
//     $firstMonthEmployees = $filteredDetailsData->first();
//     $firstEmployee = is_array($firstMonthEmployees) ? reset($firstMonthEmployees) : null;

//     // Now safely get the state ID
//     $stateFormId = $firstEmployee['state_id'] ?? $stateId;

//     // Fetch template details from the statewise forms table
//     $stateForm = StateWiseAllForms::where('state_id', $stateFormId)
//         ->where('form_prefix', 'LIKE', '%TNLR%')
//         ->where('is_active', 1)
//         ->first();

//     if (!$stateForm) {
//         return ['error' => "{$functionName}: No active FormX found for this state."];
//     }

//     // Compose the Blade view path from DB
//     $templateName = "{$stateForm->directory_name}.{$stateForm->html_form_name}";
//     if (!view()->exists($templateName)) {
//         return ['error' => "{$functionName}: The view '{$templateName}' does not exist."];
//     }

//     $pdfData = [
//         'tnDetails' => $filteredDetailsData,
//         'month' => $month,
//         'page' => $templateName,
//         'is_pdf' => true,
//     ];

//     // Generate the PDF content
//     $pdfContent = PDF::loadView($templateName, $pdfData)
//         ->setPaper('a3', 'landscape')
//         ->output();

//     // Define the storage path for the PDF
//     $s3Path = "State_{$stateFormId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/LeaveFormX.pdf";

//     $saved = Storage::disk('public')->put($s3Path, $pdfContent);
//     if (!$saved) {
//         return ['error' => "{$functionName}: Failed to save PDF to storage."];
//     }

//     // Prepare data to save in DB
//     $request = [
//         'user_id'    => $user,
//         'company_id' => $companyId,
//         'entity_id'  => $entityId,
//         'branch_id'  => $branchId,
//         'state_id'   => $stateFormId,
//         'form_name'  => $stateForm->html_form_name,
//         'pdf_path'   => $s3Path,
//         'month'      => $month,
//         'year'       => $year,
//     ];

//     $saveResult = $this->savestateformpdf($request);
//     if (!$saveResult) {
//         return ['error' => "{$functionName}: Failed to save PDF LeaveFormX to database."];
//     }

//     return ['success' => true, 'message' => "{$functionName}: PDF generated LeaveFormX and saved successfully."];
// }




public function generateLeaveRegisterFormX($companyId, $entityId, $branchId, $month, $year, $stateId, $user)
{
    $functionName = 'generateLeaveRegisterFormX';

    // Fetch Attendance Data for the entire year or selected months
    $detailsData = $this->LeaveRegisterController->fetchLeaveRegisterFormX($branchId, $year, $month);
    if (empty($detailsData)) {
        return ['error' => "{$functionName}: No records found for the given date range."];
    }

    $detailsData = collect($detailsData);

    // Get the month name from the month number using Carbon
    $monthName = Carbon::createFromFormat('m', $month)->format('F');

    // Filter detailsData to only include data for the selected month
    $filteredDetailsData = $detailsData->only([$monthName]);

    // Safely get the first employee from the selected month's data
    $firstMonthEmployees = $filteredDetailsData->first();
    $firstEmployee = is_array($firstMonthEmployees) ? reset($firstMonthEmployees) : null;

    // Now safely get the state ID
    $stateFormId = $firstEmployee['state_id'] ?? $stateId;

    // Fetch template details from the statewise forms table
    $stateForm = StateWiseAllForms::where('state_id', $stateFormId)
        ->where('form_prefix', 'LIKE', '%TNLR%')
        ->where('is_active', 1)
        ->first();

    if (!$stateForm) {
        return ['error' => "{$functionName}: No active FormX found for this state."];
    }

    // Compose the Blade view path from DB
    $templateName = "{$stateForm->directory_name}.{$stateForm->html_form_name}";
    if (!view()->exists($templateName)) {
        return ['error' => "{$functionName}: The view '{$templateName}' does not exist."];
    }

    $pdfData = [
        'tnDetails' => $filteredDetailsData,
        'month' => $month,
        'page' => $templateName,
        'is_pdf' => true,
    ];

    // Generate the PDF content
    $pdfContent = PDF::loadView($templateName, $pdfData)
        ->setPaper('a3', 'landscape')
        ->output();

    // Define the storage path for the PDF
    $s3Path = "State_{$stateFormId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/LeaveFormX.pdf";

    // Return the result with pdf_content and path
    return [
        'form_name' => $stateForm->html_form_name,
        'pdf_content' => $pdfContent,
        'path' => $s3Path,
    ];
}


public function stores3anddatbase(Request $request)
{
    // Step 1: Validate the request
    $validated = $request->validate([
        'company_id' => 'required|integer',
        'company_entity_id' => 'required|integer',
        'branch_entity_id' => 'required|integer',
        'state_id' => 'required|integer',
        'month' => 'required|digits:2',
        'year' => 'required|digits:4',
    ]);

    // Step 2: Extract validated data
    $companyId = $validated['company_id'];
    $entityId = $validated['company_entity_id'];
    $branchId = $validated['branch_entity_id'];
    $stateId = $validated['state_id'];
    $month = $validated['month'];
    $year = $validated['year'];
    $userId = $request->user()->id;

    // Step 3: Generate Attendance PDF
    $attendanceResult = $this->generateAttendancePdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId);


    if (isset($attendanceResult['error'])) {
        return response()->json(['status' => false, 'message' => $attendanceResult['error']], 422);
    }

    // Step 4: Call other form generators if needed
    // Example: Generate Leave Register
    // $leaveResult = $this->generateLeaveRegisterFormX(...);
    // Handle error or success

    // Step 5: Save metadata to the database (if required)
    // Example only, assumes a model exists
    /*
    FormUploadLog::create([
        'user_id' => $userId,
        'company_id' => $companyId,
        'entity_id' => $entityId,
        'branch_id' => $branchId,
        'state_id' => $stateId,
        'form_name' => $attendanceResult['form_name'],
        'pdf_path' => $attendanceResult['path'],
        'month' => $month,
        'year' => $year,
    ]);
    */

    return response()->json([
        'status' => true,
        'message' => 'Attendance PDF generated and stored successfully.',
        'data' => $attendanceResult
    ]);
}



    //    public function stores3anddatbase(Request $request)
    //     {
    //         // Validate input
    //         $validated = $request->validate([
    //             'company_id' => 'required|integer',
    //             'company_entity_id' => 'required|integer',
    //             'branch_entity_id' => 'required|integer',
    //             'state_id' => 'required|integer',
    //             'month' => 'required|digits:2',
    //             'year' => 'required|digits:4',
    //         ]);

    //         // Extract validated data
    //         $companyId = $validated['company_id'];
    //         $entityId = $validated['company_entity_id'];
    //         $branchId = $validated['branch_entity_id'];
    //         $stateId = $validated['state_id'];
    //         $month = $validated['month'];
    //         $year = $validated['year'];
    //         $user = $request->user()->id;

    //         // Fetch active forms for this state
    //         $statewise = StateWiseAllForms::where('state_id', $stateId)
    //             ->where('is_active', 1)
    //             ->select('form_name', 'state_id', 'form_prefix', 'html_form_name', 'directory_name', 'is_active', 'bulkss3pdfsave_functions')
    //             ->get();

    //         // Filter only those forms which have functions to call
    //         $withFunction = $statewise->filter(function ($item) {
    //             return !empty($item->bulkss3pdfsave_functions);
    //         });

    //         $errorsInFunctions = [];
    //         $missingFunctions = [];

    //         if ($withFunction->isNotEmpty()) {
    //             // Gather all function names from DB, split by commas and clean up
    //             $bulksfunctions = [];
    //             foreach ($withFunction as $form) {
    //                 $funcs = explode(',', $form->bulkss3pdfsave_functions);
    //                 $bulksfunctions = array_merge($bulksfunctions, $funcs);
    //             }
    //             $bulksfunctions = array_unique(array_map('trim', $bulksfunctions));

    //             // Check if methods exist, call them if yes, else add to missingFunctions array
    //             foreach ($bulksfunctions as $bulk) {
    //                 if (method_exists($this, $bulk)) {
    //                     $result = $this->$bulk($companyId, $entityId, $branchId, $month, $year, $stateId, $user);

    //                     if (isset($result['error']) && $result['error']) {
    //                         $errorsInFunctions[] = $result['error'];
    //                     }
    //                 } else {
    //                     $missingFunctions[] = $bulk;
    //                 }
    //             }
    //         }

    //         dd($missingFunctions);



    
    //         // Prepare error response if needed
    //         if (!empty($missingFunctions) || !empty($errorsInFunctions)) {
    //             $allErrors = array_merge(
    //                 !empty($missingFunctions) ? ['Missing functions: ' . implode(', ', $missingFunctions)] : [],
    //                 $errorsInFunctions
    //             );

    //             $formattedErrors = [];
    //             foreach ($allErrors as $index => $error) {
    //                 $formattedErrors[] = ($index + 1) . '. ' . $error;
    //             }

    //             return response()->json([
    //                 'errors' => implode(' | ', $formattedErrors),
    //                 'message' => 'We processed the state-wise PDF successfully, except for some PDFs:'
    //             ], 400);
    //         }

    //         return response()->json([
    //             'success' => 'All forms processed successfully.'
    //         ], 200);
    //     }


        // public function stores3anddatbase(Request $request)
        // {
        //     // Validate input
        //     $validated = $request->validate([
        //         'company_id' => 'required|integer',
        //         'company_entity_id' => 'required|integer',
        //         'branch_entity_id' => 'required|integer',
        //         'state_id' => 'required|integer',
        //         'month' => 'required|digits:2',
        //         'year' => 'required|digits:4',
        //     ]);

        //     $companyId = $validated['company_id'];
        //     $entityId = $validated['company_entity_id'];
        //     $branchId = $validated['branch_entity_id'];
        //     $stateId = $validated['state_id'];
        //     $month = $validated['month'];
        //     $year = $validated['year'];
        //     $user = $request->user()->id;
        //     $email = $request->user()->email;

        //     // Fetch active forms for this state with bulk functions
        //     $statewise = StateWiseAllForms::where('state_id', $stateId)
        //         ->where('is_active', 1)
        //         ->select('form_name', 'state_id', 'form_prefix', 'html_form_name', 'directory_name', 'is_active', 'bulkss3pdfsave_functions')
        //         ->get();

        //     $withFunction = $statewise->filter(fn($item) => !empty($item->bulkss3pdfsave_functions));

        //     $errorsInFunctions = [];
        //     $missingFunctions = [];
        //     $collectedPdfPaths = [];

        //     if ($withFunction->isNotEmpty()) {
        //         // Get unique function names
        //         $bulkFunctions = [];
        //         foreach ($withFunction as $form) {
        //             $funcs = explode(',', $form->bulkss3pdfsave_functions);
        //             $bulkFunctions = array_merge($bulkFunctions, $funcs);
        //         }
        //         $bulkFunctions = array_unique(array_map('trim', $bulkFunctions));
        //         // Call each function dynamically
        //         foreach ($bulkFunctions as $func) {
        //             if (method_exists($this, $func)) {
        //                 $result = $this->$func($companyId, $entityId, $branchId, $month, $year, $stateId, $user);

        //                 if (!empty($result['error'])) {
        //                     $errorsInFunctions[] = $result['error'];
        //                 }

        //                 if (!empty($result['pdf_path'])) {
        //                     $collectedPdfPaths[] = $result['pdf_path'];
        //                 }
        //             } else {
        //                 $missingFunctions[] = $func;
        //             }
        //         }
        //     }

        //     // Add existing PDFs from DB for user + branch + year + month
        //     $existingPdfs = StateFormPdf::where('user_id', $user)
        //         ->where('branch_id', $branchId)
        //         ->where('year', $year)
        //         ->where('month', $month)
        //         ->latest('updated_at')
        //         ->get();

        //     foreach ($existingPdfs as $pdf) {
        //         if (!empty($pdf->pdf_path)) {
        //             $collectedPdfPaths[] = $pdf->pdf_path;
        //         }
        //     }

        //     $collectedPdfPaths = array_unique($collectedPdfPaths);

        //     // Prepare full paths for ZIP
        //     $fullPdfPaths = [];
        //     foreach ($collectedPdfPaths as $pdfPath) {
        //         $fullPath = storage_path('app/public/' . $pdfPath);
        //         if (file_exists($fullPath)) {
        //             $fullPdfPaths[] = $fullPath;
        //         } else {
        //             Log::warning("PDF file not found: $fullPath");
        //         }
        //     }

        //     // Create ZIP with individual PDFs
        //     $zipDir = storage_path('app/public/zips');
        //     if (!file_exists($zipDir)) {
        //         mkdir($zipDir, 0755, true);
        //     }

        //     $zipPath = $zipDir . '/state_forms_' . time() . '.zip';

        //     $zip = new ZipArchive();
        //     if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
        //         foreach ($fullPdfPaths as $pdfFile) {
        //             $zip->addFile($pdfFile, basename($pdfFile));
        //         }
        //         $zip->close();
        //     } else {
        //         Log::error("Failed to create ZIP archive at $zipPath");
        //     }

        //     // Send email with ZIP attachment
        //     Mail::to($email)->send(new StateFormsProcessingReportMail($missingFunctions, $errorsInFunctions, $zipPath));

        //     // Optional: cleanup ZIP after sending
        //     // if (file_exists($zipPath)) unlink($zipPath);

        //     return response()->json([
        //         'message' => 'Processing completed. Email sent.',
        //         'missing_functions' => $missingFunctions,
        //         'errors_in_functions' => $errorsInFunctions,
        //     ]);
        // }

        // // Example PDF generating function
        // protected function generatePdf($companyId, $entityId, $branchId, $month, $year, $stateId, $user)
        // {
        //     $pdfFileName = "pdfs/company_{$companyId}_form_generatePdf_" . time() . ".pdf";
        //     $pdfFullPath = storage_path('app/public/' . $pdfFileName);

        //     if (!file_exists(dirname($pdfFullPath))) {
        //         mkdir(dirname($pdfFullPath), 0755, true);
        //     }

        //     // For demo: just create a text file pretending it's PDF content
        //     file_put_contents($pdfFullPath, "PDF content for company $companyId");

        //     return ['error' => false, 'pdf_path' => $pdfFileName];
        // }

        // // Example function without PDF generation
        // protected function saveFormData($companyId, $entityId, $branchId, $month, $year, $stateId, $user)
        // {
        //     return ['error' => false];
        // }


        }
        
