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


class CompanyWiseBulkUploadController extends Controller
{
    protected $CompanyHierarchyController;
    protected $AllPdfGenrationForms;
    protected $EaseCompliancePdfController;
    protected $WorkmenForm1Controller;
    protected $AccidentController;
    protected $LeaveRegisterController;

    // Constructor for injecting dependencies
    public function __construct(CompanyHierarchyController $CompanyHierarchyController, AllPdfGenrationForms $AllPdfGenrationForms, EaseCompliancePdfController $EaseCompliancePdfController,WorkmenForm1Controller $WorkmenForm1Controller, AccidentController $AccidentController,LeaveRegisterController $LeaveRegisterController)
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
    

    public function generateChildLabourForm($company, $entity, $branch, $month, $year, $state_id)
{
    try {
        // Prepare month-year string
        $month_year = $year . '-' . sprintf('%02d', $month);

        // Fetch form details from your service
        $detailsData = $this->AllPdfGenrationForms->childLabour($branch, $month_year, $state_id);

        // Get the active form template for the specified state
        $stwa = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', 'LIKE', '%CL%') // CL - Child Labour
            ->where('is_active', 1)
            ->first();

        if (!$stwa) {
            return ['error' => 'No active forms found for this state.'];
        }

        // Generate view name
        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        // Check if the blade view exists
        if (!view()->exists($pdfViewName)) {
            return ['error' => "The view '{$pdfViewName}' does not exist."];
        }

        // Data passed to the PDF view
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
        $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/ChildLabourForm.pdf";

        // Upload the PDF content to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

        // Check if the upload was successful
        if ($uploadResult['success']) {
            // Insert a new record into the CompanyWiseBulkUpload table
            $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                'company_id'     => $company,
                'entity_id'      => $entity,
                'branch_id'      => $branch,
                'state_id'       => $state_id,
                'document_type'  => 'ChildLabour',
                'month_year'     => $year . '-' . sprintf('%02d', $month),
                'document_file_path' => $s3Path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Check if the record was created successfully
            if (!$CompanyWiseBulkUpload) {
                return ['error' => 'Failed to create CompanyWiseBulkUpload record.'];
            }

        } else {
            // Handle the upload failure
            return ['error' => 'Failed to upload Child Labour form to S3.'];
        }
    } catch (\Exception $e) {
        // Catch any exception that occurs during the process
        return ['error' => 'An error occurred: ' . $e->getMessage()];
    }
}

public function generateAttendancePdf($company, $entity, $branch, $month, $year, $state_id)
{
    // Fetch the attendance data for the given month and year
    $attendanceData = AttendanceRegister::whereMonth('attendance_register.monthly_start_date', $month)
    ->whereYear('attendance_register.monthly_start_date', $year)
    ->where('attendance_register.is_active', 1)
    ->where('attendance_register.branch_entity_id', $branch)
    ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
    ->select('attendance_register.monthly_start_date', 'attendance_register.monthly_end_date', 'company_branch.branch_prefix')
    ->groupBy('attendance_register.monthly_start_date', 'attendance_register.monthly_end_date', 'company_branch.branch_prefix')
    ->get();


    // Check if attendance data is empty
    if ($attendanceData->isEmpty()) {
        return ['error' => 'No attendance data found for this state.'];
    }

    $resultData = [];
    foreach ($attendanceData as $cycle) {
        try {
            // Parse the start and end dates of the cycle
            $startDateCycle = Carbon::parse($cycle->monthly_start_date);
            $endDateCycle = Carbon::parse($cycle->monthly_end_date);
            $branchCode = $cycle->branch_prefix;
        } catch (\Exception $e) {
            // Handle invalid date format
            $resultData[] = [
                'start_date' => $cycle->monthly_start_date,
                'end_date' => $cycle->monthly_end_date,
                'status' => 'failed',
                'message' => 'Invalid date format'
            ];
            continue;
        }

        // Fetch attendance data
        $dataFetched = $this->AllPdfGenrationForms->fetchAttendanceData(
            'attendance', $branch, $startDateCycle, $endDateCycle, $branchCode
        );


        // Check if attendance data is fetched
        if (empty($dataFetched)) {
            return ['error' => 'No attendance data retrieved for this state.'];
        }
        // Extract fetched data
        $detailsData = $dataFetched['attendanceData'];
        $dailyPCounts = $dataFetched['dailyPCounts'];
        $totalPayableDays = $dataFetched['totalPayableDays'];
        $salaryData = $dataFetched['salaryData'];
        $totalOtHours = $dataFetched['totalOtHours'];

  // If no attendance details, skip this cycle
            if ($detailsData->isEmpty()) {
                return [
                    'error' => 'No attendance data found',
                ];
            }
        // Fetch the state-wise form
        $stateWiseForm = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', 'LIKE', '%AR%') 
            ->where('is_active', 1)
            ->first();

        // Check if state-wise form exists
        if (!$stateWiseForm) {
            return ['error' => 'No state-wise form found for this state.'];
        }
        // Get the PDF view name from the form
        $pdfViewName = "{$stateWiseForm->directory_name}.{$stateWiseForm->html_form_name}";

        // Generate the date range for the attendance
        $dates = [];
        $tempDate = clone $startDateCycle;
        while ($tempDate <= $endDateCycle) {
            $dates[] = $tempDate->format('d-m-Y');
            $tempDate->addDay();
        }

        // Fetch employee IDs for the attendance data
        $employeeIds = $detailsData->pluck('emp_comapny_job_id');

        // Fetch daily attendance
        $dailyAttendance = DB::table('daily_attendance_register')
            ->whereIn('employee_id', $employeeIds)
            ->whereBetween('attendance_date', [$startDateCycle, $endDateCycle])
            ->orderBy('employee_id')
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('employee_id');

        // Prepare data for the PDF
        $pdfData = [
            'details' => $detailsData,
            'dates' => $dates,
            'dailyAttendance' => $dailyAttendance,
            'dailyPCounts' => $dailyPCounts,
            'totalPayableDays' => $totalPayableDays,
            'salaryData' => $salaryData,
            'totalOtHours' => $totalOtHours,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        // Generate the PDF
        $pdf = PDF::loadView($pdfViewName, $pdfData)
                  ->setPaper('a1', 'landscape');


        // Extract the raw PDF content
        $pdfContent = $pdf->output();

        // Construct the S3 path for saving the PDF
        $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/Start_{$startDateCycle->format('Ymd')}End{$endDateCycle->format('Ymd')}_Attendance.pdf";

        // Upload the PDF content to S3
        $uploaded = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

        // Check if the upload was successful
        if ($uploaded['success']) {
            // Insert the record into the CompanyWiseBulkUpload table
            $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                'company_id'         => $company,
                'entity_id'          => $entity,
                'branch_id'          => $branch,
                'state_id'           => $state_id,
                'document_type'      => 'Attendance',
                'month_year'         => $year . '-' . sprintf('%02d', $month),
                'document_file_path' => $s3Path,
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);

            // Check if the database entry was unsuccessful
            if (!$CompanyWiseBulkUpload) {
                return ['error' => 'Failed to save uploaded file information to the database.'];
            }
        } else {
            // Handle upload failure
            return ['error' => 'Failed to upload the PDF to S3.'];
        }
    }

}

    
// public function generatePayPdf($branchId, $date, $branchCode, $prefix)
// {
//     // Validate and process input parameters
//     $dateRange = str_replace('to', ' - ', $date);
//     $dateParts = explode(' - ', $dateRange);

//     if (count($dateParts) !== 2) {
//         return ['error' => 'Invalid date range format.'];
//     }

//     try {
//         [$startDateCycle, $endDateCycle] = array_map(fn($d) => Carbon::parse(trim($d)), $dateParts);
//     } catch (\Exception $e) {
//         return ['error' => 'Invalid date format provided.'];
//     }

//     // Fetch pay data
//     $detailsData = collect($this->AllPdfGenrationForms->fetchPayData('pay', $branchId, $startDateCycle, $endDateCycle, $branchCode));
//     $totalPayableDays = 0;
//     $salaryData = 0;
//     $totalOtHours = 0;

//     if ($detailsData->isEmpty()) {
//         return ['error' => 'No pay data found for the given criteria.'];
//     }

//     $data = $detailsData->first();

//     // Fetch active state-wise forms
//     $stateWiseForm = StateWiseAllForms::where([
//         ['state_id', '=', $data['id']],
//         ['form_prefix', '=', $prefix],
//         ['is_active', '=', 1]
//     ])->first();

//     if (!$stateWiseForm) {
//         return ['error' => 'No active forms found for this state.'];
//     }

//     // Construct PDF view name
//     $pdfViewName = "{$stateWiseForm->directory_name}.{$stateWiseForm->html_form_name}";

//     // Generate date range for PDF
//     $dates = [];
//     $tempDate = clone $startDateCycle;
//     while ($tempDate <= $endDateCycle) {
//         $dates[] = $tempDate->format('d-m-Y');
//         $tempDate->addDay();
//     }

//     // Prepare data for PDF
//     $pdfData = [
//         'details' => $detailsData,
//         'dates' => $dates,
//         'totalPayableDays' => $totalPayableDays,
//         'salaryData' => $salaryData,
//         'totalOtHours' => $totalOtHours,
//         'page' => $pdfViewName,
//         'is_pdf' => true,
//     ];

//     // Generate PDF
//     $pdf = PDF::loadView($pdfData['page'], $pdfData)
//         ->setPaper('a1', 'landscape');

//     // Define file path and S3 upload path
//     $pdfPath = storage_path('app/temp_pdf_file.pdf');
//     file_put_contents($pdfPath, $pdf->output());

//     $s3Path = "State_{$data['state_id']}/Company_{$branchCode}/Entity_{$prefix}/Branch_{$branchId}/month_{$startDateCycle->format('m')}/year_{$startDateCycle->format('Y')}Pay.pdf";

//     // Upload PDF to S3
//     $uploaded = Storage::disk('s3')->put($s3Path, file_get_contents($pdfPath));

//     if ($uploaded) {
//         // Insert the record into the CompanyWiseBulkUpload table
//         $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
//             'company_id'         => $company,
//             'entity_id'          => $entity,
//             'branch_id'          => $branchId,
//             'state_id'           => $data['state_id'],
//             'document_type'      => 'pay',
//             'month_year'         => $startDateCycle->format('Y-m'),
//             'document_file_path' => $s3Path,
//             'created_at'         => now(),
//             'updated_at'         => now(),
//         ]);

//         // Check if the database entry was unsuccessful
//         if (!$CompanyWiseBulkUpload) {
//             return ['error' => 'Failed to save uploaded file information to the database.'];
//         }
//     } else {
//         // Handle upload failure
//         return ['error' => 'Failed to upload the PDF to S3.'];
//     }

// }

    

    public function generateadvanceAmount($companyId, $entityId, $branchId, $month, $year, $stateId,)
    {
        try {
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
                return ['error' => 'No active forms found for this state.'];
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
    
        } catch (\Exception $e) {
            // Catch any general exceptions and return the error message with a key
            return ['error' => 'An unexpected error occurred: ' . $e->getMessage()];
        }
    }

    public function generateSuspesion($companyId, $entityId, $branchId, $month, $year ,$stateId)
    {
        $supensionDate = Carbon::createFromDate($year, $month)->format('Y-m');
    
        // Fetch suspension data based on form (attendance or pay)
        $detailsData = $this->AllPdfGenrationForms->supensionData($branchId, $supensionDate);
        $data = $detailsData->first();
    

    
        if (!$data) {
            return ['error' => 'No supensionData found for this state.'];
        }
    
        if ($data) {
            $detailsData = collect($detailsData);
            $data = ['details' => $detailsData];
        } else {
            $detailsnillData = $this->supensionNillData($branchId, $stateId);
            if (!($detailsnillData && !empty($detailsnillData))) {
                return ['error' => 'No suspension nill data found for this state.'];
            }
            
            $detailsnillData = collect($detailsnillData);
            $data = ['details' => $detailsnillData];
        }
    
        // Fetch form details based on state
        $stwa = StateWiseAllForms::where('state_id', $stateId)
            ->where('form_prefix', 'LIKE', '%SF%')
            ->where('is_active', 1)
            ->first();
    
        if (!$stwa) {
            return ['error' => 'No active forms found for this state.'];
        }
    
        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";
    
        if (!$pdfViewName) {
            return ['error' => 'No matching form found.'];
        }
    
        // Prepare PDF data
        $pdfData = array_merge($data, [
            'monthyear' => $supensionDate,
            'page'      => $pdfViewName,
            'is_pdf'    => true,
        ]);
    
        // Generate PDF
        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
            ->setPaper('a4', 'landscape')
            ->output();
    
        // Define S3 path
        $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Suspension.pdf";
    
        // Upload to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
    
        // Log upload result
        if ($uploadResult['success']) {
            $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                'company_id'          => $companyId,
                'entity_id'           => $entityId,
                'branch_id'           => $branchId,
                'state_id'            => $stateId,
                'document_type'       => 'Suspension',
                'month_year'          => $year . '-' . sprintf('%02d', $month),
                'document_file_path'  => $s3Path,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);
    
            if (!$CompanyWiseBulkUpload) {
                return ['error' => 'CompanyWiseBulkUpload record creation failed.'];
            }
        } else {
            return ['error' => 'S3 upload failed, form not saved.'];
        }
    
    }
    
    public function supensionNillData($branchId, $stateID)
        {
        return  DB::table('company_branch')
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
                    'company_name'   => $item->company_name ?? 'No company name available',
                    'branch_address' => $item->branch_address ?? 'No branch name available',
                    'location_code'  => $item->location_code ?? 'No location code available',
                    'state_name'     => $item->state_name ?? 'No State available',
                    'emp_name'     => $item->emp_name ?? 'No State available',

                ];
            });
    }
        public function generatematernitypdf($company, $entity, $branch, $month, $year, $state_id)
        {
            // Query to fetch all eligible female employees
            $employees = DB::table('attendance_register')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->leftJoin('maternity_benefit', 'maternity_benefit.employee_id', '=', 'attendance_register.employee_id')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
                ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->where('employee_personal_details.gender', 'Female')
                ->where('attendance_register.branch_entity_id', $branch)
                ->where('company_branch.branch_state_id', $state_id)
                ->select('emp_company_table.employee_id')
                ->groupBy('emp_company_table.employee_id')
                ->get();
        
            if ($employees->isEmpty()) {
                return ['error' => 'No female employees found for maternity leave in this branch and state.'];
            }
        
            // Get the active form template
            $stwa = StateWiseAllForms::where('state_id', $state_id)
                ->where('form_prefix', 'LIKE', '%MF%')
                ->where('is_active', 1)
                ->first();
        
            if (!$stwa) {
                return ['error' => 'No active maternity forms found for this state.'];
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
                $detailsData = $this->AllPdfGenrationForms->maternityFormData($branch, $employeeId, $year, $state_id);
        
                if ($detailsData->isEmpty()) {
                    return ['error' => "No maternity form data found for employee ID {$employeeId}."];
                }
        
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
                $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/{$employeeId}_maternityForm.pdf";
        
                // Upload the PDF content to S3
                $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
        
                if ($uploadResult['success']) {
                    // Insert a new record into the CompanyWiseBulkUpload table
                    $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                        'company_id'         => $company,
                        'entity_id'          => $entity,
                        'branch_id'          => $branch,
                        'state_id'           => $state_id,
                        'document_type'      => 'Maternity',
                        'month_year'         => $year . '-' . sprintf('%02d', $month),
                        'document_file_path' => $s3Path,
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ]);
        
                    if (!$CompanyWiseBulkUpload) {
                        return ['error' => 'Failed to insert data into CompanyWiseBulkUpload table.'];
                    }
        
                } else {
                    return ['error' => 'Failed to upload maternity form PDF to S3.'];
                }
            }
        
        }


        public function generateCompliancePdf($companyId, $entityId, $branchId, $month, $year, $stateId)
        {
       
            $month_year = $year . '-' . sprintf('%02d', $month);
        
            // Fetch compliance data
            $detailsData = $this->EaseCompliancePdfController->fetchPayData($branchId, $month_year, $stateId);
        
            // Check if compliance data is empty
            if ($detailsData->isEmpty()) {
                return ['error' => 'No form data EaseCompliancePdf available for the given parameters.'];
            }
        
            // Fetch active form details
            $stwa = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%EC%')
                ->where('is_active', 1)
                ->first();
        
            if (!$stwa) {
                return ['error' => 'No active EaseCompliancePdf forms found for this state.'];
            }
        
            // Extract form details
            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;
            $pdfViewName = "{$directory_name}.{$form_name}";
        
            // Check if the view exists
            if (!view()->exists($pdfViewName)) {
                return ['error' => "The view '{$pdfViewName}' EaseCompliancePdf does not exist."];
            }
        
            // Prepare data for PDF generation
        $pdfData = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];
        
            // Generate PDF content
            $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                ->setPaper('a2', 'landscape')
                ->output();
     
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/EaseOfCompliances.pdf";
        
            // Upload the PDF to S3
            $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
        
            // Handle S3 upload failure
            if (!$uploadResult['success']) {
                return ['error' => 'Failed to upload PDF to S3 for EaseOfCompliance.'];
            }
        
            // Save the record in the CompanyWiseBulkUpload table
            $bulkUploadRecord = CompanyWiseBulkUpload::create([
                'company_id' => $companyId,
                'entity_id' => $entityId,
                'branch_id' => $branchId,
                'state_id' => $stateId,
                'document_type' => 'EaseOfCompliance',
                'month_year' => $month_year,
                'document_file_path' => $s3Path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        
            // Handle record creation failure
            if (!$bulkUploadRecord) {
                return ['error' => 'Failed to save document record for EaseOfCompliance.'];
            }
        
          
        }
        
    public function generateFormB($company, $entity, $branch, $month, $year, $state_id)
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
        try {
            $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                ->setPaper('a4', 'landscape')
                ->output();
        } catch (\Exception $e) {
            return ['error' => 'Error generating the PDF: ' . $e->getMessage()];
        }

        // Step 8: Define the S3 path for the PDF
        $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/FORMB.pdf";

        // Step 9: Upload the PDF content to S3
        try {
            $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
        } catch (\Exception $e) {
            return ['error' => 'Error uploading the PDF to S3: ' . $e->getMessage()];
        }

        // Step 10: Check if the upload was successful
        if ($uploadResult['success']) {
            // Step 11: Insert a new record into the CompanyWiseBulkUpload table
            try {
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
                    return ['error' => 'Failed to create CompanyWiseBulkUpload record.'];
                }

                return ['success' => 'Form B successfully generated and uploaded.'];

            } catch (\Exception $e) {
                return ['error' => 'Error saving to database: ' . $e->getMessage()];
            }
        } else {
            // Handle the upload failure
            return ['error' => 'Failed to upload Form B to S3.'];
        }
    }
    
    public function generatelwfpdf($companyId, $entityId, $branchId, $month, $year ,$stateId)
    {
        // Ensure $stateId is valid before proceeding
        if (!$stateId) {
            return ['error' => 'State ID not found for the given branch.'];
        }
    
        // Fetch LWF form data
        $detailsData = $this->AllPdfGenrationForms->lwfFormData($branchId, $year, $month, $stateId); // Use $branchId instead of $branch_entity_id
    
        // Validate if data exists
        if (empty($detailsData)) {
            return ['error' => 'No form data available for the given parameters.'];
        }
    
        // Fetch the active form details
        $stwa = StateWiseAllForms::where('state_id', $stateId)
            ->where(function ($query) {
                $query->where('form_prefix', 'LIKE', '%LW%')
                    ->orWhere('form_prefix', 'LIKE', '%LJ%');
            })
            ->where('is_active', 1)
            ->first();
    
        if (!$stwa) {
            return ['error' => 'No active forms found for this state.'];
        }
    
        // Construct view name
        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";
    
        // Validate if the view exists
        if (!view()->exists($pdfViewName)) {
            return ['error' => "The view '{$pdfViewName}' does not exist."];
        }
    
        // Prepare data for PDF
        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];
    
        // Generate PDF content
        try {
            $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                ->setPaper('a4', 'landscape')
                ->output();
        } catch (\Exception $e) {
            return ['error' => 'Error generating PDF: ' . $e->getMessage()];
        }
    
        // Define the S3 path for the PDF
        $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/FormALWF.pdf";
    
        // Upload the PDF content to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
    
        // Check if the upload was successful
        if ($uploadResult['success']) {
            // Insert a new record into the CompanyWiseBulkUpload table
            $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                'company_id'     => $companyId,
                'entity_id'      => $entityId,
                'branch_id'      => $branchId,
                'state_id'       => $stateId,
                'document_type'  => 'LWF Form',
                'month_year'     => $year . '-' . sprintf('%02d', $month),
                'document_file_path' => $s3Path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            if (!$CompanyWiseBulkUpload) {
                return ['error' => 'Failed to create CompanyWiseBulkUpload record.'];
            }
    
        } else {
            // Handle the upload failure
            return ['error' => 'Failed to upload LWF form to S3.'];
        }
    }
            
        public function generateWorkmen($companyId, $entityId, $branchId, $month, $year ,$stateId)
        {   
            try {
                // Format the month-year for filtering purposes
                $monthYear = Carbon::createFromDate($year, $month)->format('Y-m');
                
                // Fetch workmen data based on provided parameters
                $detailsData = $this->WorkmenForm1Controller->workmenData($branchId, $monthYear, $stateId);
        
                if ($detailsData->isEmpty()) {
                    return ['error' => 'No form data available for the given parameters.'];
                }
        
                $data = $detailsData->first(); 
        
                if (!isset($data->id)) {
                    return ['error' => 'Invalid data received.'];
                }
        
                // Fetch state-wise forms for the given state ID with the form prefix 'WM' (Workmen)
                $stwa = StateWiseAllForms::where('state_id', $stateId)
                    ->where('form_prefix', 'LIKE', '%WM%')
                    ->where('is_active', 1)
                    ->first();
                
                if (!$stwa) { // If no active form is found
                    return ['error' => 'No active forms found for this state.'];
                }
        
                // Prepare the form name and directory
                $form_name = $stwa->html_form_name; 
                $directory_name = $stwa->directory_name;
                
                // Construct the full view name for the form
                $pdfViewName = "{$directory_name}.{$form_name}";
        
                if (!view()->exists($pdfViewName)) {
                    return ['error' => "The view '{$pdfViewName}' does not exist."]; // Ensure the view exists
                }
        
                // Convert detailsData to a collection if it's an array
                $detailsData = collect($detailsData);
        
                if ($detailsData->isEmpty()) {
                    return ['error' => 'No records found for the given date range.'];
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
        
                // Define the S3 path for the PDF document
                $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/WorkmenForm1.pdf";
        
                // Upload the PDF content to S3
                $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
        
                if ($uploadResult['success']) {
                    // Insert a new record into the CompanyWiseBulkUpload table
                    $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                        'company_id' => $companyId,
                        'entity_id' => $entityId,
                        'branch_id' => $branchId,
                        'state_id' => $stateId,
                        'document_type' => 'Workmen',
                        'month_year' => $year . '-' . sprintf('%02d', $month),
                        'document_file_path' => $s3Path,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
        
                    if (!$CompanyWiseBulkUpload) {
                        return ['error' => 'Failed to create Workmen record in database.'];
                    }
        
        
                } else {
                    return ['error' => 'Failed to upload Workmen form to S3.'];
                }
        
            } catch (\Exception $e) {
                // Catch any exceptions and return the error message
                return ['error' => 'An error occurred while generating the Workmen form: ' . $e->getMessage()];
            }
        }
    
        public function generatenfpdf($companyId, $entityId, $branchId, $month, $year, $stateId)
        {
            // Fetch the required data
            $detailsData = $this->AllPdfGenrationForms->nfFormData($branchId, $year, $month, $stateId);
            
            // Fetch the active form details
            $stwa = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%NF%')
                ->where('is_active', 1)
                ->first();
        
            if (!$stwa) {
                return ['error' => 'No active forms found for this state.'];
            }
        
            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;
            $pdfViewName = "{$directory_name}.{$form_name}";
        
            // Debugging: Ensure the view file exists
            if (!view()->exists($pdfViewName)) {
                return ['error' => "The view '{$pdfViewName}' does not exist."];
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
            
            // Define the S3 path for the PDF
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/NFHForm.pdf";
        
            // Upload the PDF content to S3
            $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
        
            // Check if the upload was successful
            if ($uploadResult['success']) {
                // Insert a new record into the CompanyWiseBulkUpload table
                $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                    'company_id'         => $companyId,
                    'entity_id'          => $entityId,
                    'branch_id'          => $branchId,
                    'state_id'           => $stateId,
                    'document_type'      => 'NFH Form',
                    'month_year'         => $year . '-' . sprintf('%02d', $month),
                    'document_file_path' => $s3Path,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);
        
                // Check if the database insertion was unsuccessful
                if (!$CompanyWiseBulkUpload) {
                    return ['error' => 'Failed to save NFH form data to CompanyWiseBulkUpload table.'];
                }
            } else {
                // Handle the upload failure
                return ['error' => 'Failed to upload NFH form to S3.'];
            }
        
            // Return success
        }
        
        public function generatePayRegPdf($company, $entity, $branch, $month, $year, $state_id)
        {
            $payCycles = PayRegister::whereMonth('pay_register.monthly_start_date', $month)
                ->whereYear('pay_register.monthly_start_date', $year)
                ->where('pay_register.is_active', 1)
                ->where('pay_register.branch_entity_id', $branch)
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
                ->select('pay_register.monthly_start_date', 'pay_register.monthly_end_date', 'company_branch.branch_prefix')
                ->groupBy('pay_register.monthly_start_date', 'pay_register.monthly_end_date', 'company_branch.branch_prefix')
                ->get();
        
            if ($payCycles->isEmpty()) {
                return ['error' => 'No pay cycles found for the given input.'];
            }
        
            foreach ($payCycles as $cycle) {
                $startDate = Carbon::parse($cycle->monthly_start_date);
                $endDate = Carbon::parse($cycle->monthly_end_date);
                $branchPrefix = $cycle->branch_prefix;
        
                $regData = collect($this->AllPdfGenrationForms->fetchPayData('payreg', $branch, $startDate, $endDate, $branchPrefix));
        
                if ($regData->isEmpty()) {
                    return ['error' => 'No data found in fetchPayData for the given input.'];
                }
        
                $stateForm = StateWiseAllForms::where('state_id', $state_id)
                    ->where('form_prefix', 'LIKE', '%PR%')
                    ->where('is_active', 1)
                    ->first();
        
                if (!$stateForm) {
                    return ['error' => 'No active pay register form configuration found for the selected state.'];
                }
        
                $pdfViewName = "{$stateForm->directory_name}.{$stateForm->html_form_name}";
        
                $dates = [];
                $temp = clone $startDate;
                while ($temp <= $endDate) {
                    $dates[] = $temp->format('d-m-Y');
                    $temp->addDay();
                }
        
                $pdfContent = PDF::loadView($pdfViewName, [
                    'details' => $regData,
                    'dates' => $dates,
                    'page' => $pdfViewName,
                    'is_pdf' => true,
                ])->setPaper('a1', 'landscape')->output();
        
                $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/Start_{$startDate->format('Ymd')}End{$endDate->format('Ymd')}_payreg.pdf";
        
                $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
        
                if (!$uploadResult['success']) {
                    return ['error' => 'Failed to upload pay register PDF to S3.'];
                }
        
                $uploadRecord = CompanyWiseBulkUpload::create([
                    'company_id'         => $company,
                    'entity_id'          => $entity,
                    'branch_id'          => $branch,
                    'state_id'           => $state_id,
                    'document_type'      => 'Pay',
                    'month_year'         => $year . '-' . sprintf('%02d', $month),
                    'document_file_path' => $s3Path,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);
        
                if (!$uploadRecord) {
                    return ['error' => 'Failed to save pay register details in the database.'];
                }
            }
        
        }
        public function generateOtPdf($company, $entity, $branch, $month, $year, $state_id)
{
    // Step 1: Fetch OT form data
    $detailsData = $this->AllPdfGenrationForms->otFormData($branch, $year, $month, $state_id);

    if ($detailsData->isEmpty()) {
        return ['error' => 'No OT form data found for the given input.'];
    }

    // Step 2: Get form info from the StateWiseAllForms table
    $formInfo = StateWiseAllForms::where('state_id', $state_id)
        ->where('form_prefix', 'LIKE', '%OT%')
        ->where('is_active', 1)
        ->first();

    if (!$formInfo) {
        return ['error' => 'No active OT form configuration found for this state.'];
    }

    // Step 3: Prepare view and data for PDF
    $pdfViewName = "{$formInfo->directory_name}.{$formInfo->html_form_name}";

    $pdfData = [
        'details' => $detailsData,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ];

    // Step 4: Generate PDF content
    $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a3', 'landscape')
        ->output();

    // Step 5: Define S3 path
    $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/OTForm.pdf";

    // Step 6: Upload PDF to S3
    $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

    if (!$uploadResult['success']) {
        return ['error' => 'Failed to upload OT PDF to S3.'];
    }

    // Step 7: Save entry in CompanyWiseBulkUpload table
    $bulkUpload = CompanyWiseBulkUpload::create([
        'company_id'         => $company,
        'entity_id'          => $entity,
        'branch_id'          => $branch,
        'state_id'           => $state_id,
        'document_type'      => 'OT Form',
        'month_year'         => $year . '-' . sprintf('%02d', $month),
        'document_file_path' => $s3Path,
        'created_at'         => now(),
        'updated_at'         => now(),
    ]);

    if (!$bulkUpload) {
        return ['error' => 'Failed to save OT PDF upload record in the database.'];
    }

}


// public function generateAccidentRegister($companyId, $entityId, $branchId, $month, $year, $stateId)
// {
//     $monthYear = Carbon::createFromDate($year, $month)->format('Y-m');

//     // Step 1: Fetch accident data
//     $detailsData = $this->AccidentController->accidentData($branchId, $monthYear);
//     if ($detailsData->isEmpty()) {
//         return ['error' => 'No accident data available for the given parameters.'];
//     }

//     $data = $detailsData->first();
//     if (!isset($data->id)) {
//         return ['error' => 'Invalid accident data received.'];
//     }

//     // Step 2: Fetch form info
//     $formInfo = StateWiseAllForms::where('state_id', $stateId)
//         ->where('form_prefix', 'LIKE', '%AAC%')
//         ->where('is_active', 1)
//         ->first();

//     if (!$formInfo) {
//         return ['error' => 'No active AAC form found for this state.'];
//     }

//     $pdfViewName = "{$formInfo->directory_name}.{$formInfo->html_form_name}";

//     // Step 3: Prepare data for the PDF
//     $pdfData = [
//         'details' => collect($detailsData), // Ensure it's a collection
//         'page' => $pdfViewName,
//         'is_pdf' => true,
//     ];

//     // Step 4: Generate PDF
//     $pdfContent = PDF::loadView($pdfViewName, $pdfData)
//         ->setPaper('a3', 'landscape')
//         ->output();

//     // Step 5: Define the S3 path
//     $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Accident.pdf";

//     // Step 6: Upload to S3
//     $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

//     if (!$uploadResult['success']) {
//         return ['error' => 'Failed to upload accident register PDF to S3.'];
//     }

//     // Step 7: Insert into CompanyWiseBulkUpload
//     $bulkUpload = CompanyWiseBulkUpload::create([
//         'company_id'         => $companyId,
//         'entity_id'          => $entityId,
//         'branch_id'          => $branchId,
//         'state_id'           => $stateId,
//         'document_type'      => 'Accident',
//         'month_year'         => $year . '-' . sprintf('%02d', $month),
//         'document_file_path' => $s3Path,
//         'created_at'         => now(),
//         'updated_at'         => now(),
//     ]);

//     if (!$bulkUpload) {
//         return ['error' => 'Failed to record accident PDF info in the database.'];
//     }

// }





    public function mainFormU($company, $entity, $branch, $year, $state_id)
    {
        try {
            $formConfig = StateWiseAllForms::where('state_id', $state_id)
                ->where('form_prefix', 'LIKE', '%KAFU%')
                ->where('is_active', 1)
                ->first();

            if ($formConfig) {
                $collectedData = $this->generateformUpdf($company, $entity, $branch, $year, $state_id);

                if (isset($collectedData['error'])) {
                    return ['error' => 'Failed to collect data in mainFormU from generateformUpdf.'];
                }
            } else {
                $collectedData = $this->generateforformTNFUDate($company, $entity, $branch, $year, $state_id);

                if (isset($collectedData['error'])) {
                    return ['error' => 'Failed to collect data in mainFormU from generateforformTNFUDate.'];
                }
            }


        } catch (\Exception $e) {
            return ['error' => 'An unexpected error occurred in mainFormU: ' . $e->getMessage()];
        }
    }

    public function generateFormUpdf($company, $entity, $branch,$month ,$year, $state_id)
    {

        // Fetching the form data
        $collectedData = $this->AllPdfGenrationForms->formUData($state_id, $branch, $year);
        // Check if data is collected successfully

        if (empty($collectedData)) {
            return back()->withErrors(['message' => 'No collected data found.']);
        }
        
        // Fetching holiday count from the database
        $holidayCount = DB::table('company_holidays_list')
            ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
            ->where('company_holidays_list.branch_id', $branch)
            ->where('company_holidays_list.is_active', 1)
            ->whereYear('master_holidays.date', $year)
            ->count();
    // dd($holidayCount);
    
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
            $finalDeductions =$collectedData['finalDeductions'] ;
            $contractorLabourData =$collectedData['contractorLabourData'] ;
            $finalSuspendedandCompensationData =$collectedData['finalSuspendedandCompensationData'] ;
            $payrollDataonlyforearned =$collectedData['payrollDataonlyforearned'] ;
            $womenworkers160daysAfter =$collectedData['womenworkers160daysAfter'] ;
            $dischargedDismissedWomenWorkersCount =$collectedData['dischargedDismissedWomenWorkersCount'] ;
            $AdditionalLeaveANDMaternitybenefitpaid =$collectedData['AdditionalLeaveANDMaternitybenefitpaid'] ;
            $Establishmentdetails =$collectedData['Establishmentdetails'] ;


            $pdfData = [
                'Establishmentdetails' =>$Establishmentdetails,
                'AdditionalLeaveANDMaternitybenefitpaid' =>$AdditionalLeaveANDMaternitybenefitpaid,
                'womenworkers160daysAfter' =>$womenworkers160daysAfter,
                'dischargedDismissedWomenWorkersCount'=>$dischargedDismissedWomenWorkersCount,
                'payrollDataonlyforearned' =>$payrollDataonlyforearned,
                'finalSuspendedandCompensationData' =>$finalSuspendedandCompensationData,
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
                'company_id'     => $company,
                'entity_id'      => $entity,
                'branch_id'      => $branch,
                'state_id'       => $state_id,
                'document_type'  => 'KAFormU',
                'month_year'     => $year,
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


    public function generateForFormTNFUDate($companyId, $entityId, $branchId, $month, $year, $stateId)
    {
       
    
        // First query to fetch the state-wise form along with state_name
        $stateWiseForm = StateWiseAllForms::join('states', 'states.id', '=', 'state_wise_forms.state_id')
            ->where('state_wise_forms.state_id', $stateId)
            ->where('state_wise_forms.form_prefix', 'LIKE', '%FU%')
            ->where('state_wise_forms.is_active', 1)
            ->select('state_wise_forms.*', 'states.state_name') // Fetch form and state_name
            ->first();
    
        if (!$stateWiseForm) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }
    
        // Extract form details
        $formName = $stateWiseForm->html_form_name;
        $directoryName = $stateWiseForm->directory_name;
        $pdfViewName = "{$directoryName}.{$formName}";
        $stateName = $stateWiseForm->state_name;
    
        if (!$pdfViewName) {
            return ['error' => "No matching form found IN {$stateName}."];        }
    
        // Fetch data for Tamil Nadu-specific forms
        $fhedcData = $this->AllPdfGenrationForms->getDetailsTNFU($stateWiseForm->form_prefix, $branchId, $year, $stateId);
    
        // Check if fetched data is empty
        if ($fhedcData->isEmpty()) {
            return ['error' => "No relevant {$stateName} Form U data found for PDF generation."]; 
        }
    
        // Prepare data for PDF generation
        $data = [
            'page'      => $pdfViewName,
            'FHEDCData' => $fhedcData->toArray(),
            'is_pdf'    => true,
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
            'company_id'         => $companyId,
            'entity_id'          => $entityId,
            'branch_id'          => $branchId,
            'state_id'           => $stateId,
            'document_type'      => "{$stateWiseForm->form_prefix}FormU",
            'month_year'         => $year,
            'document_file_path' => $s3Path,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
    
        if (!$bulkUploadRecord) {
            return ['error' => ' generateForFormTNFU Failed to save the CompanyWiseBulkUpload record.'];
        }
    
    }
    


    
public function generateAccidentRegister($companyId, $entityId, $branchId, $month, $year, $stateId)
{
    try {
        $monthYear = Carbon::createFromDate($year, $month)->format('Y-m');

        // Fetch accident data
        $accidentData = $this->AccidentController->accidentData($branchId, $monthYear);

        if ($accidentData->isEmpty()) {
            return ['error' => 'No accident data found for the specified month and branch.'];
        }

        $firstEntry = $accidentData->first();
        if (empty($firstEntry->id)) {
            return ['error' => 'Invalid accident data format received.'];
        }

        // Fetch the appropriate state form configuration
        $formConfig = StateWiseAllForms::where('state_id', $stateId)
            ->where('form_prefix', 'LIKE', '%AAC%')
            ->where('is_active', 1)
            ->first();

        if (!$formConfig) {
            return ['error' => 'No active accident form found for the selected state.'];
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
            return ['error' => 'Failed to upload the PDF to the S3 bucket.'];
        }

        // Log the upload
        $uploadLog = CompanyWiseBulkUpload::create([
            'company_id'         => $companyId,
            'entity_id'          => $entityId,
            'branch_id'          => $branchId,
            'state_id'           => $stateId,
            'document_type'      => 'Accident',
            'month_year'         => "{$year}-" . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        if (!$uploadLog) {
            return ['error' => 'Failed to log the PDF upload in the database.'];
        }


    } catch (\Exception $e) {
        return ['error' => 'An unexpected error occurred while generating the accident register: ' . $e->getMessage()];
    }
}


    public function generateLeaveRegisterFormH($company, $entity, $branch, $month, $year, $state_id)
        {
            // Query to fetch all eligible female employees
            $employees = DB::table('attendance_register')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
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
                return ['error' => 'No female employees found for maternity leave in this branch and state.'];
            }
        
            // Get the active form template
            $stwa = StateWiseAllForms::where('state_id', $state_id)
                ->where('form_prefix', 'LIKE', '%KALH%')
                ->where('is_active', 1)
                ->first();
        
            if (!$stwa) {
                return ['error' => 'No active maternity forms found for this state.'];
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
                    return ['error' => "No maternity form data found for employee ID {$employeeId}."];
                }
        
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
                $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/year_{$year}/{$employeeId}_LeaveFormH.pdf";
        
                // Upload the PDF content to S3
                $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
        
                if ($uploadResult['success']) {
                    // Insert a new record into the CompanyWiseBulkUpload table
                    $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                        'company_id'         => $company,
                        'entity_id'          => $entity,
                        'branch_id'          => $branch,
                        'state_id'           => $state_id,
                        'document_type'      => 'Leave FormH',
                        'month_year'         => $year,
                        'document_file_path' => $s3Path,
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ]);
        
                    if (!$CompanyWiseBulkUpload) {
                        return ['error' => 'Failed to insert data into CompanyWiseBulkUpload table.'];
                    }
        
                } else {
                    return ['error' => 'Failed to upload Leave formH form PDF to S3.'];
                }
            }
        
        }

        public function generateLeaveRegisterFormF($company, $entity, $branch, $month, $year, $state_id)
        {
            // Query to fetch all eligible female employees
            $employees = DB::table('attendance_register')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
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
                return ['error' => 'No female employees found for maternity leave in this branch and state.'];
            }
        
            // Get the active form template
            $stwa = StateWiseAllForms::where('state_id', $state_id)
                ->where('form_prefix', 'LIKE', '%KALR%')
                ->where('is_active', 1)
                ->first();
        
            if (!$stwa) {
                return ['error' => 'No active maternity forms found for this state.'];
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
                    return ['error' => "No maternity form data found for employee ID {$employeeId}."];
                }
        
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
                $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/year_{$year}/{$employeeId}_LeaveFormF.pdf";
        
                // Upload the PDF content to S3
                $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
        
                if ($uploadResult['success']) {
                    // Insert a new record into the CompanyWiseBulkUpload table
                    $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
                        'company_id'         => $company,
                        'entity_id'          => $entity,
                        'branch_id'          => $branch,
                        'state_id'           => $state_id,
                        'document_type'      => 'Leave FormF',
                        'month_year'         => $year,
                        'document_file_path' => $s3Path,
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ]);
        
                    if (!$CompanyWiseBulkUpload) {
                        return ['error' => 'Failed to insert data into CompanyWiseBulkUpload table.'];
                    }
        
                } else {
                    return ['error' => 'Failed to upload Leave formF form PDF to S3.'];
                }
            }
        
        }

        public function generateLeaveRegisterFormX($company, $entity, $branch, $month, $year, $state_id)
{
    // Fetch Attendance Data for the entire year or selected months
    $detailsData = $this->LeaveRegisterController->fetchLeaveRegisterFormX($branch, $year, $month);  // Call fetchLeaveRegisterFormX
    if (empty($detailsData)) {
        return back()->withErrors(['error' => 'No records found for the given date range.']);
    }

    $detailsData = collect($detailsData);

    // Get the month name from the month number using Carbon
    $monthName = Carbon::createFromFormat('m', $month)->format('F');  // 'F' gives the full month name (e.g., 'March')

    // Filter detailsData to only include data for the selected month
    $filteredDetailsData = $detailsData->only([$monthName]);

    // Safely get the first employee from the selected month's data
    $firstMonthEmployees = $filteredDetailsData->first(); // This is an array of employees
    $firstEmployee = is_array($firstMonthEmployees) ? reset($firstMonthEmployees) : null;

    // Now safely get the state ID
    $stateId = $firstEmployee['state_id'] ?? null;
    // Fetch template details from the statewise forms table
    $stateForm = StateWiseAllForms::where('state_id',$state_id)
        ->where('form_prefix', 'LIKE', '%TNLR%') // Adjust prefix for FormX
        ->where('is_active', 1)
        ->first();

    if (!$stateForm) {
        return back()->withErrors(['error' => 'No active FormX found for this state.']);
    }

    // Compose the Blade view path from DB
    $templateName = "{$stateForm->directory_name}.{$stateForm->html_form_name}";
    $pdfData = [
        'tnDetails' => $filteredDetailsData,  // Pass only the selected month data
        'month' => $month,
        'page' => $templateName,
        'is_pdf' => true,
    ];
    
    // Generate the PDF content
    $pdfContent = PDF::loadView($templateName, $pdfData)
    ->setPaper('a4', 'landscape')
    ->output();

    // Define the S3 path for the PDF
    $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/LeaveFormX.pdf";

    // Upload the PDF content to S3
    $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

    if ($uploadResult['success']) {
        // Insert a new record into the CompanyWiseBulkUpload table
        $CompanyWiseBulkUpload = CompanyWiseBulkUpload::create([
            'company_id'         => $company,
            'entity_id'          => $entity,
            'branch_id'          => $branch,
            'state_id'           => $state_id,
            'document_type'      => 'Leave FormX',
            'month_year'         => "{$year}-" . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        if (!$CompanyWiseBulkUpload) {
            return ['error' => 'Failed to insert data into CompanyWiseBulkUpload table.'];
        }

    } else {
        return ['error' => 'Failed to upload Leave formX PDF to S3.'];
    }
}



    public function storeAttendanceJson(Request $request)
    {
        $data = $request->only(['company_id', 'entity_id', 'branch_id', 'state_id', 'month', 'year']);
    
        $companyId = $data['company_id'];
        $entityId = $data['entity_id'];
        $branchId = $data['branch_id'];
        $stateId = $data['state_id'];
        $month = $data['month'];
        $year = $data['year'];
    
        $results = [
            'success' => [],
            'failed' => [],
        ];
    
        // Advance PDF
        $advance = $this->generateadvanceAmount($companyId, $entityId, $branchId, $month, $year ,$stateId);
        if ($advance) {
            $results['success']['advance'] = $advance;
        } else {
            $results['failed'][] = '❌ Advance form not generated';
        }
    
        // Child Labour PDF
        $childlabour = $this->generateChildLabourForm($companyId, $entityId, $branchId, $month, $year, $stateId);
        if ($childlabour) {
            $results['success']['childlabour'] = $childlabour;
        } else {
            $results['failed'][] = '❌ Child Labour form not generated';
        }
    
        // Suspension PDF
        $suspension = $this->generateSuspesion($companyId, $entityId, $branchId, $month, $year ,$stateId);
        if ($suspension) {
            $results['success']['suspension'] = $suspension;
        } else {
            $results['failed'][] = '❌ Suspension form not generated';
        }
    
        // Maternity PDF
        $maternity = $this->generatematernitypdf($companyId, $entityId, $branchId, $month, $year, $stateId);
        if ($maternity) {
            $results['success']['maternity'] = $maternity;
        } else {
            $results['failed'][] = '❌ Maternity form not generated';
        }
    
        // FormB PDF
        $formb = $this->generateFormB($companyId, $entityId, $branchId, $month, $year, $stateId);
        if ($formb) {
            $results['success']['formb'] = $formb;
        } else {
            $results['failed'][] = '❌ FormB form not generated';
        }
    
        // Ease of Compliances
        $easeOfCompliances = $this->generateCompliancePdf($companyId, $entityId, $branchId, $month, $year ,$stateId);
        if ($easeOfCompliances) {
            $results['success']['ease_of_compliances'] = $easeOfCompliances;
        } else {
            $results['failed'][] = '❌ Ease of Compliances form not generated';
        }
    
        // LWF Monthly
        $lwfMonthly = $this->generatelwfpdf($companyId, $entityId, $branchId, $month, $year ,$stateId);
        if ($lwfMonthly) {
            $results['success']['lwf_monthly'] = $lwfMonthly;
        } else {
            $results['failed'][] = '❌ LWF Monthly form not generated';
        }
    
        // Workmen
        $workmen = $this->generateWorkmen($companyId, $entityId, $branchId, $month, $year ,$stateId);
        if ($workmen) {
            $results['success']['workmen'] = $workmen;
        } else {
            $results['failed'][] = '❌ Workmen form not generated';
        }
    
        // Attendance
        $attendance = $this->generateAttendancePdf($companyId, $entityId, $branchId, $month, $year, $stateId);
        if ($attendance) {
            $results['success']['attendance'] = $attendance;
        } else {
            $results['failed'][] = '❌ Attendance form not generated';
        }
    
        // Pay Register
        $pay = $this->generatePayRegPdf($companyId, $entityId, $branchId, $month, $year, $stateId);
        if ($pay) {
            $results['success']['pay'] = $pay;
        } else {
            $results['failed'][] = '❌ Pay Register form not generated';
        }
    
        // NFH Form
        $nfhForm = $this->generatenfpdf($companyId, $entityId, $branchId, $month, $year, $stateId);
        if ($nfhForm) {
            $results['success']['nfhForm'] = $nfhForm;
        } else {
            $results['failed'][] = '❌ NFH form not generated';
        }
    
        // OT Form
        $ot = $this->generateotpdf($companyId, $entityId, $branchId, $month, $year, $stateId);
        if ($ot) {
            $results['success']['ot'] = $ot;
        } else {
            $results['failed'][] = '❌ OT form not generated';
        }
    
        // Accident Register
        $accidant = $this->generateAccidentRegister($companyId, $entityId, $branchId, $month, $year, $stateId);
        if ($accidant) {
            $results['success']['accidant'] = $accidant;
        } else {
            $results['failed'][] = '❌ Accident Register form not generated';
        }
    
        // Form U
        $formU = $this->mainFormU($companyId, $entityId, $branchId, $year, $stateId);
        if ($formU) {
            $results['success']['formU'] = $formU;
        } else {
            $results['failed'][] = '❌ Form U not generated';
        }
    
        // Final response
        return response()->json([
            'message' => empty($results['failed']) 
                ? '✅ All forms generated and uploaded successfully.'
                : '⚠️ Some forms failed to generate or upload. Please review the failed list.',
            's3_paths' => $results['success'],
            'failed' => [
                'count' => count($results['failed']),
                'forms' => $results['failed']
            ],
        ]);
    }

    public function stores3anddatbase(Request $request)
    {
        // 1. Validate input
        $validated = $request->validate([
            'company_id'         => 'required|integer',
            'company_entity_id'  => 'required|integer',
            'branch_entity_id'   => 'required|integer',
            'state_id'           => 'required|integer',
            'month'              => 'required|digits:2',
            'year'               => 'required|digits:4',
        ]);
    
        // 2. Extract validated data
        $companyId  = $validated['company_id'];
        $entityId   = $validated['company_entity_id'];
        $branchId   = $validated['branch_entity_id'];
        $stateId    = $validated['state_id'];
        $month      = $validated['month'];
        $year       = $validated['year'];
    
        // 3. Fetch active forms for this state
        $statewise = StateWiseAllForms::where('state_id', $stateId)
            ->where('is_active', 1)
            ->select('form_name', 'state_id', 'form_prefix', 'html_form_name', 'directory_name', 'is_active', 'bulkss3pdfsave_functions')
            ->get();
    
        // 4. Separate those with and without function names
        $withFunction = $statewise->filter(function ($item) {
            return isset($item->bulkss3pdfsave_functions) && !empty($item->bulkss3pdfsave_functions);
        });
    
        $withoutFunction = $statewise->filter(function ($item) {
            return empty($item->bulkss3pdfsave_functions);
        });
    
        // 5. Execute each valid function dynamically if functions exist
        $errorsInFunctions = [];
        $missingFunctions = [];
        if ($withFunction->isNotEmpty()) {
            $bulksfunctions =  $withFunction->pluck('bulkss3pdfsave_functions')->toArray();
            // Loop through each function in the array
           // dd($bulksfunctions); 

            // $bulksfunctions =  ['generateCompliancePdf'];

            foreach ($bulksfunctions as $bulk) {
                if (method_exists($this, $bulk)) {
                    // Call the function dynamically
                    $result = $this->$bulk($companyId, $entityId, $branchId, $month, $year, $stateId);
                    // Check if the result has an error
                    if (isset($result['error']) && $result['error']) {
                        $errorsInFunctions[] =  $result['error'];
                    }
                } else {
                    $missingFunctions[] = $bulk;
                }
            }
        }
    dd($errorsInFunctions); 
        // 6. Return appropriate response based on missing functions or errors
        if (!empty($missingFunctions)) {
            $allErrors = array_merge(
                !empty($missingFunctions) ? ['Missing functions: ' . implode(', ', $missingFunctions)] : [],
                $errorsInFunctions
            );
    
            // Format as 1. error1, 2. error2...
            $formattedErrors = [];
            foreach ($allErrors as $index => $error) {
                $formattedErrors[] = ($index + 1) . '. ' . $error;
            }
    
            return back()->withErrors([
                'error' => implode(' | ', $formattedErrors)
            ]);
        }
    
        if (!empty($errorsInFunctions)) {
            $allErrors = array_merge(
                $errorsInFunctions
            );
    
            // 2) Prefix each element with its position: 1. …, 2. …, …
            $formattedErrors = [];
            foreach ($allErrors as $index => $error) {
                $formattedErrors[] = ($index + 1) . '. ' . $error;
            }
    
            // 3) Turn the array into a single string separated by “ | ”
            $errorString = implode(' | ', $formattedErrors);
        
            return back()->with([
                'success' => 'We processed the state-wise PDF successfully, except for some PDFs: ',
                'danger'  => $errorString
            ]);


        }
    
        // 7. If everything is processed successfully
        return back()->with('success', 'All forms processed successfully.');
    }
}    