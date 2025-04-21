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

    // Constructor for injecting dependencies
    public function __construct(CompanyHierarchyController $CompanyHierarchyController, AllPdfGenrationForms $AllPdfGenrationForms, EaseCompliancePdfController $EaseCompliancePdfController,WorkmenForm1Controller $WorkmenForm1Controller, AccidentController $AccidentController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->AllPdfGenrationForms = $AllPdfGenrationForms;
        $this->EaseCompliancePdfController = $EaseCompliancePdfController;
        $this->WorkmenForm1Controller = $WorkmenForm1Controller;
        $this->AccidentController = $AccidentController;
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
    public function uploadData(Request $request)
    {
   
        // Fetch state-wise form data
        $stateId     = $request->state_id;
        $branchId    = $request->branch_id;
        $date        = $request->date;
        $branchCode  = $request->branch_code;
    
        // Get all forms for the given state
        $stateForms = StateWiseAllForms::where('state_id', 145)
            ->select('form_name', 'form_prefix')
            ->get();


        $attendancePdf = $this->generateAttendancePdf($branchId, $date, $branchCode, $prefix);
    
    
    
        // Generate Pay PDF
        $payPdf = $this->generatePayPdf($branchId, $date, $branchCode, $prefix);
    
             $childlabour =    $this->generateChildLabourForm($prefix, $branch_entity_id, $month_year, $state_id);

        // Fetch company and state-wise hierarchy
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        // Get input from request
        $state = $request->input('state');
        $branchSelect = $request->input('branch');
        
        $data['page'] = "CompanyWiseBulkUpload.company_wise_bulk_list";

        // Return the view with necessary data
        return view('admin-main-view')->with($data);
    }


    
    public function generateChildLabourForm($company, $entity, $branch, $month, $year, $state_id)
    {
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
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        // Generate view name
        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        // Check if the blade view exists
        if (!view()->exists($pdfViewName)) {
            return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
        }

        // Data passed to the PDF view
        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];


        // Construct S3 path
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
        CompanyWiseBulkUpload::create([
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
    } else {
        // Handle the upload failure
        $errorFile['name'] = $fileData['document_type'];
    }

    // Return a JSON response with the upload status
    return response()->json([
        'status'  => $uploadResult['success'] ? 'success' : 'failed',
        'message' => $uploadResult['success']
            ? 'Child Labour Form PDF uploaded successfully to S3 bucket.'
            : 'Failed to upload Child Labour Form PDF.',
        's3Path'  => $uploadResult['path'],
        'url'     => $uploadResult['url'],
    ]);

    }

    


    public function generateAttendancePdf($company, $entity, $branch, $month, $year, $state_id)
    {
        $attendanceData = AttendanceRegister::whereMonth('attendance_register.monthly_start_date', $month)
            ->whereYear('attendance_register.monthly_start_date', $year)
            ->where('attendance_register.is_active', 1)
            ->where('attendance_register.branch_entity_id', $branch)
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
            ->select('monthly_start_date', 'monthly_end_date', 'company_branch.branch_prefix')
            ->groupBy('monthly_start_date', 'monthly_end_date', 'company_branch.branch_prefix')
            ->get();
        if ($attendanceData->isEmpty()) {
            return response()->json([
                'message' => 'Attendance PDF processing completed.',
                'results' => [],
                'error' => 'No attendance cycles found for the selected month and branch.'
            ], 404);
        }
    
        $resultData = [];
    
        foreach ($attendanceData as $cycle) {
            try {
                $startDateCycle = Carbon::parse($cycle->monthly_start_date);
                $endDateCycle = Carbon::parse($cycle->monthly_end_date);
                $branchCode = $cycle->branch_prefix;
            } catch (\Exception $e) {
                $resultData[] = [
                    'start_date' => $cycle->monthly_start_date,
                    'end_date' => $cycle->monthly_end_date,
                    'status' => 'failed',
                    'message' => 'Invalid date format'
                ];
                continue;
            }
    
            $dataFetched = $this->AllPdfGenrationForms->fetchAttendanceData(
                'attendance', $branch, $startDateCycle, $endDateCycle, $branchCode
            );
    
            $detailsData = $dataFetched['attendanceData'];
            $dailyPCounts = $dataFetched['dailyPCounts'];
            $totalPayableDays = $dataFetched['totalPayableDays'];
            $salaryData = $dataFetched['salaryData'];
            $totalOtHours = $dataFetched['totalOtHours'];
    
            if ($detailsData->isEmpty()) {
                $resultData[] = [
                    'start_date' => $startDateCycle->toDateString(),
                    'end_date' => $endDateCycle->toDateString(),
                    'status' => 'skipped',
                    'message' => 'No attendance data found'
                ];
                continue;
            }
    
            $data = $detailsData->first();
    
            $stateWiseForm = StateWiseAllForms::where('state_id', $state_id)
                ->where('form_prefix', 'LIKE', '%AR%') 
                ->where('is_active', 1)
                ->first();
    
            if (!$stateWiseForm) {
                $resultData[] = [
                    'start_date' => $startDateCycle->toDateString(),
                    'end_date' => $endDateCycle->toDateString(),
                    'status' => 'skipped',
                    'message' => 'No active state form found'
                ];
                continue;
            }
    
            $pdfViewName = "{$stateWiseForm->directory_name}.{$stateWiseForm->html_form_name}";
    
            $dates = [];
            $tempDate = clone $startDateCycle;
            while ($tempDate <= $endDateCycle) {
                $dates[] = $tempDate->format('d-m-Y');
                $tempDate->addDay();
            }
    
            $employeeIds = $detailsData->pluck('emp_comapny_job_id');
    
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
            
            // Construct the S3 path
            $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/Start_{$startDateCycle->format('Ymd')}End{$endDateCycle->format('Ymd')}_Attendance.pdf";
            
            // Upload the PDF content to S3
            $uploaded = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
            
            // Record the upload in the database if successful
            if ($uploaded) {
                CompanyWiseBulkUpload::create([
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
            }
            
            // Prepare the result data
            $resultData[] = [
                'start_date' => $startDateCycle->toDateString(),
                'end_date'   => $endDateCycle->toDateString(),
                'status'     => $uploaded ? 'success' : 'failed',
                's3_path'    => $uploaded ? $s3Path : null,
                'message'    => $uploaded ? 'Uploaded successfully' : 'Upload failed',
            ];
            
        }
    
         // Return the JSON response
        return response()->json([
            'message' => 'Attendance PDF processing completed.',
            'results' => $resultData,
            
        ]);
        
    }



    public function generatePayPdf($branchId, $date, $branchCode, $prefix)
{
    // Validate and process input parameters
    $dateRange = str_replace('to', ' - ', $date);
    $dateParts = explode(' - ', $dateRange);

    if (count($dateParts) !== 2) {
        return back()->withErrors(['error' => 'Invalid date range format.']);
    }

    try {
        [$startDateCycle, $endDateCycle] = array_map(fn($d) => Carbon::parse(trim($d)), $dateParts);
    } catch (\Exception $e) {
        return back()->withErrors(['error' => 'Invalid date format provided.']);
    }

    // Fetch pay data
    $detailsData = collect($this->AllPdfGenrationForms->fetchPayData('pay', $branchId, $startDateCycle, $endDateCycle, $branchCode));
    $totalPayableDays = 0;
    $salaryData = 0;
    $totalOtHours = 0;

    if ($detailsData->isEmpty()) {
        return back()->withErrors(['error' => 'No pay data found for the given criteria.']);
    }

    $data = $detailsData->first();

    // Fetch active state-wise forms
    $stateWiseForm = StateWiseAllForms::where([
        ['state_id', '=', $data['id']],
        ['form_prefix', '=', $prefix],
        ['is_active', '=', 1]
    ])->first();

    if (!$stateWiseForm) {
        return back()->withErrors(['error' => 'No active forms found for this state.']);
    }

    // Construct PDF view name
    $pdfViewName = "{$stateWiseForm->directory_name}.{$stateWiseForm->html_form_name}";

    // Generate date range for PDF
    $dates = [];
    $tempDate = clone $startDateCycle;
    while ($tempDate <= $endDateCycle) {
        $dates[] = $tempDate->format('d-m-Y');
        $tempDate->addDay();
    }

    // Prepare data for PDF
    $pdfData = [
        'details' => $detailsData,
        'dates' => $dates,
        'totalPayableDays' => $totalPayableDays,
        'salaryData' => $salaryData,
        'totalOtHours' => $totalOtHours,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ];

    // Generate PDF
    $pdf = PDF::loadView($pdfData['page'], $pdfData)
        ->setPaper('a1', 'landscape');

    // Define file path and S3 upload path
    $pdfPath = storage_path('app/temp_pdf_file.pdf');
    file_put_contents($pdfPath, $pdf->output());
    $s3Path = "State_{$data['state_id']}/Company_{$branchCode}/Entity_{$prefix}/Branch_{$branchId}/month_{$startDateCycle->format('m')}/year_{$startDateCycle->format('Y')}Pay.pdf";

    // Upload PDF to S3
    $uploaded = Storage::disk('s3')->put($s3Path, file_get_contents($pdfPath));

    if ($uploaded) {
        // Delete temporary file after upload
        unlink($pdfPath);
        return response()->json(['message' => 'Pay PDF uploaded to S3 successfully.', 's3Path' => $s3Path]);
    } else {
        unlink($pdfPath);
        return back()->withErrors(['error' => 'Failed to upload Pay PDF to S3.']);
    }


}
public function generateadvanceAmount($companyId, $entityId, $branchId, $stateId, $month, $year)
{
    $advanceDate = Carbon::createFromDate($year, $month)->format('Y-m');

    $detailsData = $this->AllPdfGenrationForms->advanceAmountData($branchId,$advanceDate);

    // Get the active form template for the specified state
    $stwa = StateWiseAllForms::where('state_id', $stateId)
    ->where('form_prefix', 'LIKE', '%AD%') // CL - Child Labour
    ->where('is_active', 1)
    ->first();

    if (!$stwa) {
        return back()->withErrors(['error' => 'No active forms found for this state.']);
    }

    // Generate view name
    $form_name = $stwa->html_form_name;
    $directory_name = $stwa->directory_name;
    $pdfViewName = "{$directory_name}.{$form_name}";

    // Check if the blade view exists
    if (!view()->exists($pdfViewName)) {
        return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
    }

    // Data passed to the PDF view
    $pdfData = [
        'details' => $detailsData,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ];

    
    $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a4', 'landscape')
        ->output();
     // Define the S3 path for the PDF
     $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/AdvanceAmount.pdf";

    // Upload the PDF content to S3
    $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

    // Check if the upload was successful
    if ($uploadResult['success']) {
        // Insert a new record into the CompanyWiseBulkUpload table
        CompanyWiseBulkUpload::create([
            'company_id'     => $companyId,
            'entity_id'      => $entityId,
            'branch_id'      => $branchId,
            'state_id'       => $stateId,
            'document_type'  => 'Advance',
            'month_year'     => $year . '-' . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        // Handle the upload failure
        $errorFile['name'] = $fileData['document_type'];
    }

    // Return a JSON response with the upload status
    return response()->json([
        'status'  => $uploadResult['success'] ? 'success' : 'failed',
        'message' => $uploadResult['success']
            ? 'Advance Form PDF uploaded successfully to S3 bucket.'
            : 'Failed to upload Advance Form PDF.',
        's3Path'  => $uploadResult['path'],
        'url'     => $uploadResult['url'],
    ]);

}


public function generateSuspesion($companyId, $entityId, $branchId, $stateId, $month, $year)
{
    $supensionDate = Carbon::createFromDate($year, $month)->format('Y-m');
    // Fetch data based on form name (attendance or pay)
    $detailsData = $this->AllPdfGenrationForms->supensionData($branchId, $supensionDate);
    $data = $detailsData->first();

    if ($data) {
        $detailsData = collect($detailsData);
        $data = ['details' => $detailsData]; // ✅ Fixed missing semicolon
    } else {
        $detailsnillData = $this->supensionNillData($branchId, $stateId);
        $detailsnillData = collect($detailsnillData);
        $data = ['details' => $detailsnillData]; // ✅ Fixed missing semicolon
    }
    // Fetch state-wise forms for the given state ID
    $stwa = StateWiseAllForms::where('state_id', $stateId)
        ->where('form_prefix', 'LIKE', '%SF%')
        ->where('is_active', 1)
        ->first();

    if (!$stwa) {
        return back()->withErrors(['error' => 'No active forms found for this state.']);
    }

    $form_name = $stwa->html_form_name;
    $directory_name = $stwa->directory_name;
    $pdfViewName = "{$directory_name}.{$form_name}";

    if (!$pdfViewName) {
        return back()->withErrors(['error' => 'No matching form found.']);
    }

    // Merge additional data for PDF generation
    $pdfData = array_merge($data, [
        'monthyear' => $supensionDate,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ]);


    $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a4', 'landscape')
        ->output();
     // Define the S3 path for the PDF
     $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Suspension.pdf";

    // Upload the PDF content to S3
    $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

    // Check if the upload was successful
    if ($uploadResult['success']) {
        // Insert a new record into the CompanyWiseBulkUpload table
        CompanyWiseBulkUpload::create([
            'company_id'     => $companyId,
            'entity_id'      => $entityId,
            'branch_id'      => $branchId,
            'state_id'       => $stateId,
            'document_type'  => 'Suspension',
            'month_year'     => $year . '-' . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        // Handle the upload failure
        $errorFile['name'] = $fileData['document_type'];
    }

    // Return a JSON response with the upload status
    return response()->json([
        'status'  => $uploadResult['success'] ? 'success' : 'failed',
        'message' => $uploadResult['success']
            ? 'Suspension Form PDF uploaded successfully to S3 bucket.'
            : 'Failed to upload Suspension Form PDF.',
        's3Path'  => $uploadResult['path'],
        'url'     => $uploadResult['url'],
    ]);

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

    // Get the active form template
    $stwa = StateWiseAllForms::where('state_id', $state_id)
        ->where('form_prefix', 'LIKE', '%MF%')
        ->where('is_active', 1)
        ->first();

    if (!$stwa) {
        return back()->withErrors(['error' => 'No active forms found for this state.']);
    }

    $form_name = $stwa->html_form_name;
    $directory_name = $stwa->directory_name;
    $pdfViewName = "{$directory_name}.{$form_name}";

    if (!view()->exists($pdfViewName)) {
        return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
    }

    $uploadedFiles = [];

    foreach ($employees as $employee) {
        $employeeId = $employee->employee_id;

        // Get individual employee details
        $detailsData = $this->AllPdfGenrationForms->maternityFormData($branch, $employeeId, $year, $state_id);

        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];


        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a4', 'landscape')
        ->output();
     // Define the S3 path for the PDF
     $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/{$employeeId}_maternityForm.pdf";

        // Upload the PDF content to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

        if ($uploadResult['success']) {
            // Insert a new record into the CompanyWiseBulkUpload table
            CompanyWiseBulkUpload::create([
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

            $uploadedFiles[] = [
                'employee_id' => $employeeId,
                'status'      => 'success',
                'message'     => 'Maternity Form PDF uploaded successfully to S3 bucket.',
            ];
        } else {
            $uploadedFiles[] = [
                'employee_id' => $employeeId,
                'status'      => 'failed',
                'message'     => 'Failed to upload Maternity Form PDF.',
            ];
        }
    }

    // Return a JSON response with the upload statuses
    return response()->json([
        'status' => 'completed',
        'results' => $uploadedFiles,
    ]);


}

public function generateCompliancePdf($companyId, $entityId, $branchId, $stateId, $month, $year)
    {
        // Format month_year like "YYYY-MM"
        $month_year = $year . '-' . sprintf('%02d', $month);
    
        // Fetch compliance data
        $detailsData = $this->EaseCompliancePdfController->fetchPayData($branchId, $month_year, $stateId);
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No form data available for the given parameters.']);
        }
        // dd($detailsData);

        // Fetch the active form details
        $stwa = StateWiseAllForms::where('state_id', $stateId)
            ->where('form_prefix', 'LIKE', '%EC%')
            ->where('is_active', 1)
            ->first();
            // dd($stwa);

        if (!$stwa) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }
    
        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";
    
        // Validate if the view exists
        if (!view()->exists($pdfViewName)) {
            return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
        }
    
        // Prepare data for PDF
        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];
    
            
    $pdfContent = PDF::loadView($pdfViewName, $pdfData)
    ->setPaper('a2', 'landscape')
    ->output();
    // Define the S3 path for the PDF
    $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/EaseOfCompliances.pdf";

    // Upload the PDF content to S3
    $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

    // Check if the upload was successful
    if ($uploadResult['success']) {
        // Insert a new record into the CompanyWiseBulkUpload table
        CompanyWiseBulkUpload::create([
            'company_id'     => $companyId,
            'entity_id'      => $entityId,
            'branch_id'      => $branchId,
            'state_id'       => $stateId,
            'document_type'  => 'EaseOfCompliance',
            'month_year'     => $year . '-' . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        // Handle the upload failure
        $errorFile['name'] = $fileData['document_type'];
    }

    // Return a JSON response with the upload status
    return response()->json([
        'status'  => $uploadResult['success'] ? 'success' : 'failed',
        'message' => $uploadResult['success']
            ? 'Ease of Compliance Form PDF uploaded successfully to S3 bucket.'
            : 'Failed to upload Ease of Compliance Form PDF.',
        's3Path'  => $uploadResult['path'],
        'url'     => $uploadResult['url'],
    ]);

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
            return response()->json(['error' => 'Missing or invalid pay register details.'], 422);
        }
    
        // Step 3: Ensure the first item has an 'id' field (used for state validation)
        $firstItem = $detailsData['pay_register_details']->first();
        if (!$firstItem || !isset($firstItem->id)) {
            return response()->json(['error' => 'Invalid data structure: missing ID in pay register entry.'], 422);
        }
    
        // Step 4: Retrieve active Form B definition for the given state
        $formDetails = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', 'LIKE', '%QF%') // Assuming QF is for Form B
            ->where('is_active', 1)
            ->first();
    
        if (!$formDetails) {
            return response()->json(['error' => 'No active Form B found for this state.'], 422);
        }
    
        // Step 5: Prepare view name
        $pdfViewName = "{$formDetails->directory_name}.{$formDetails->html_form_name}";
        if (!view()->exists($pdfViewName)) {
            return response()->json(['error' => "PDF view '{$pdfViewName}' not found."], 422);
        }
    
        // Step 6: Set up data for the PDF view
        $pdfData = [
            'payRegisterDetails' => $detailsData['pay_register_details'],
            'totals' => $detailsData['totals'] ?? [],
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];
    
        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a4', 'landscape')
        ->output();
     // Define the S3 path for the PDF
     $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/FORMB.pdf";

    // Upload the PDF content to S3
    $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

    // Check if the upload was successful
    if ($uploadResult['success']) {
        // Insert a new record into the CompanyWiseBulkUpload table
        CompanyWiseBulkUpload::create([
            'company_id'     => $company,
            'entity_id'      => $entity,
            'branch_id'      => $branch,
            'state_id'       => $state_id,
            'document_type'  => 'FormB',
            'month_year'     => $year . '-' . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        // Handle the upload failure
        $errorFile['name'] = $fileData['document_type'];
    }

    // Return a JSON response with the upload status
    return response()->json([
        'status'  => $uploadResult['success'] ? 'success' : 'failed',
        'message' => $uploadResult['success']
            ? 'Form B quaterly PDF uploaded successfully to S3 bucket.'
            : 'Failed to upload Form B quaterly PDF.',
        's3Path'  => $uploadResult['path'],
        'url'     => $uploadResult['url'],
    ]);

    }
    
    public function generatelwfpdf ($companyId, $entityId, $branchId, $stateId, $month, $year)
    {

        // Ensure $state_id is valid before proceeding
        if (!$stateId) {
            return back()->withErrors(['error' => 'State ID not found for the given branch.']);
        }

        // Fetch LWF form data
        $detailsData = $this->AllPdfGenrationForms->lwfFormData($branchId, $year, $month, $stateId); // Use $branchId instead of $branch_entity_id

        // Validate if data exists
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No form data available for the given parameters.']);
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
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        // Construct view name
        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        // Validate if the view exists
        if (!view()->exists($pdfViewName)) {
            return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
        }

        // Prepare data for PDF
        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

    $pdfContent = PDF::loadView($pdfViewName, $pdfData)
    ->setPaper('a4', 'landscape')
    ->output();
        // Define the S3 path for the PDF
        $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/FormALWF.pdf";

        // Upload the PDF content to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

        // Check if the upload was successful
        if ($uploadResult['success']) {
            // Insert a new record into the CompanyWiseBulkUpload table
            CompanyWiseBulkUpload::create([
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
        } else {
            // Handle the upload failure
            $errorFile['name'] = $fileData['document_type'];
        }

        // Return a JSON response with the upload status
        return response()->json([
            'status'  => $uploadResult['success'] ? 'success' : 'failed',
            'message' => $uploadResult['success']
                ? 'LWF Monthly PDF uploaded successfully to S3 bucket.'
                : 'Failed to upload LWF Monthly PDF.',
            's3Path'  => $uploadResult['path'],
            'url'     => $uploadResult['url'],
        ]);

    }


    public function generateWorkmen($companyId, $entityId, $branchId, $stateId, $month, $year)
    {   
        $monthYear = Carbon::createFromDate($year, $month)->format('Y-m');
        // Fetch data based on form name
        $detailsData = $this->WorkmenForm1Controller->workmenData($branchId, $monthYear,$stateId);
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No form data available for the given parameters.']);
        }

        $data = $detailsData->first(); 

        if (!isset($data->id)) {
            return back()->withErrors(['error' => 'Invalid data received.']);
        }

        // Fetch state-wise forms for the given state ID
        $stwa = StateWiseAllForms::where('state_id', $stateId)
        ->where('form_prefix', 'LIKE', '%WM%')
        ->where('is_active', 1)
        ->first();
        
        if (!$stwa) { // Check if no active form exists
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }
        
        $pdfViewName = null;
        
        $form_name = $stwa->html_form_name; 
        $directory_name = $stwa->directory_name;
        
        $pdfViewName = "{$directory_name}.{$form_name}";
        
        

        if (!$pdfViewName) {
            return back()->withErrors(['error' => 'No matching form found.']);
        }

        // Convert detailsData to collection if it's an array
        $detailsData = collect($detailsData);

        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No records found for the given date range.']);
        }

        // Prepare data for the PDF view
        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

       
    $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a4', 'landscape')
        ->output();
     // Define the S3 path for the PDF
     $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/WorkmenForm1.pdf";

    // Upload the PDF content to S3
    $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

    // Check if the upload was successful
    if ($uploadResult['success']) {
        // Insert a new record into the CompanyWiseBulkUpload table
        CompanyWiseBulkUpload::create([
            'company_id'     => $companyId,
            'entity_id'      => $entityId,
            'branch_id'      => $branchId,
            'state_id'       => $stateId,
            'document_type'  => 'Workmen',
            'month_year'     => $year . '-' . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        // Handle the upload failure
        $errorFile['name'] = $fileData['document_type'];
    }

    // Return a JSON response with the upload status
    return response()->json([
        'status'  => $uploadResult['success'] ? 'success' : 'failed',
        'message' => $uploadResult['success']
            ? 'Workmen PDF uploaded successfully to S3 bucket.'
            : 'Failed to upload Workmen PDF.',
        's3Path'  => $uploadResult['path'],
        'url'     => $uploadResult['url'],
    ]);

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
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        // Debugging: Ensure the view file exists
        if (!view()->exists($pdfViewName)) {
            return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
        }

        // Prepare data for PDF
        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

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
        CompanyWiseBulkUpload::create([
            'company_id'     => $companyId,
            'entity_id'      => $entityId,
            'branch_id'      => $branchId,
            'state_id'       => $stateId,
            'document_type'  => 'NFH Form',
            'month_year'     => $year . '-' . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        // Handle the upload failure
        $errorFile['name'] = $fileData['document_type'];
    }

    // Return a JSON response with the upload status
    return response()->json([
        'status'  => $uploadResult['success'] ? 'success' : 'failed',
        'message' => $uploadResult['success']
            ? 'NFH PDF uploaded successfully to S3 bucket.'
            : 'Failed to upload NFH PDF.',
        's3Path'  => $uploadResult['path'],
        'url'     => $uploadResult['url'],
    ]);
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
            return response()->json([
                'message' => 'Pay register PDF generation completed.',
                'results' => [],
                'error' => 'No pay register cycles found for the selected criteria.'
            ], 404);
        }
    
        $resultData = [];
    
        foreach ($payCycles as $cycle) {
            try {
                $startDate = Carbon::parse($cycle->monthly_start_date);
                $endDate = Carbon::parse($cycle->monthly_end_date);
                $branchPrefix = $cycle->branch_prefix;
    
                $regData = collect($this->AllPdfGenrationForms->fetchPayData('payreg', $branch, $startDate, $endDate, $branchPrefix));
    
                if ($regData->isEmpty()) {
                    $resultData[] = [
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'status' => 'failed',
                        'message' => 'No pay register data found'
                    ];
                    continue;
                }
    
                $stateForm = StateWiseAllForms::where('state_id', $state_id)
                    ->where('form_prefix', 'LIKE', '%PR%')
                    ->where('is_active', 1)
                    ->first();
    
                if (!$stateForm) {
                    $resultData[] = [
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'status' => 'failed',
                        'message' => 'No active pay register forms found for this state.'
                    ];
                    continue;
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
    
                if ($uploadResult['success']) {
                    CompanyWiseBulkUpload::create([
                        'company_id' => $company,
                        'entity_id' => $entity,
                        'branch_id' => $branch,
                        'state_id'  => $state_id,
                        'document_type' => 'Pay',
                        'month_year' => $year . '-' . sprintf('%02d', $month),
                        'document_file_path' => $s3Path,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
    
                    $resultData[] = [
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'status' => 'success',
                        's3_path' => $s3Path,
                        'message' => 'Pay Register PDF uploaded successfully to S3 bucket.'
                    ];
                } else {
                    $resultData[] = [
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'status' => 'failed',
                        'message' => 'Failed to upload Pay Register PDF.'
                    ];
                }
            } catch (\Exception $e) {
                Log::error('Error generating or uploading Pay Register PDF: ' . $e->getMessage());
    
                $resultData[] = [
                    'start_date' => $cycle->monthly_start_date,
                    'end_date' => $cycle->monthly_end_date,
                    'status' => 'error',
                    'message' => 'An error occurred during PDF generation or upload'
                ];
            }
        }
    
        return response()->json([
            'message' => 'Pay register PDF generation completed.',
            'results' => $resultData
        ]);
    }

    public function generateOtPdf($company, $entity, $branch, $month, $year, $state_id)
    {
        $detailsData = $this->AllPdfGenrationForms->otFormData($branch, $year, $month, $state_id);
    
        if ($detailsData->isEmpty()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'No OT form data available for the given parameters.',
                's3Path' => null
            ], 404);
        }
    
        $formInfo = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', 'LIKE', '%OT%')
            ->where('is_active', 1)
            ->first();
    
        if (!$formInfo) {
            return response()->json([
                'status' => 'failed',
                'message' => 'No active OT form found for the selected state.',
                's3Path' => null
            ], 404);
        }
    
        $pdfViewName = "{$formInfo->directory_name}.{$formInfo->html_form_name}";
    
        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];


        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a3', 'landscape')
        ->output();
     // Define the S3 path for the PDF
     $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/month_{$month}/year_{$year}/OTForm.pdf";

    // Upload the PDF content to S3
    $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

    // Check if the upload was successful
    if ($uploadResult['success']) {
        // Insert a new record into the CompanyWiseBulkUpload table
        CompanyWiseBulkUpload::create([
            'company_id'     => $company,
            'entity_id'      => $entity,
            'branch_id'      => $branch,
            'state_id'       => $state_id,
            'document_type'  => 'OT Form',
            'month_year'     => $year . '-' . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        // Handle the upload failure
        $errorFile['name'] = $fileData['document_type'];
    }

    // Return a JSON response with the upload status
    return response()->json([
        'status'  => $uploadResult['success'] ? 'success' : 'failed',
        'message' => $uploadResult['success']
            ? 'OT PDF uploaded successfully to S3 bucket.'
            : 'Failed to upload OT PDF.',
        's3Path'  => $uploadResult['path'],
        'url'     => $uploadResult['url'],
    ]);

    }
    
    public function generateAccidentRegister($companyId, $entityId, $branchId, $month, $year, $stateId)
{   
    $monthYear = Carbon::createFromDate($year, $month)->format('Y-m');
    // Fetch data based on form name
    $detailsData = $this->AccidentController->accidentData($branchId, $monthYear);
    if ($detailsData->isEmpty()) {
        return back()->withErrors(['error' => 'No form data available for the given parameters.']);
    }

    $data = $detailsData->first(); 

    if (!isset($data->id)) {
        return back()->withErrors(['error' => 'Invalid data received.']);
    }

    // Fetch state-wise forms for the given state ID
    $stwa = StateWiseAllForms::where('state_id', $stateId)
    ->where('form_prefix', 'LIKE', '%AAC%')
    ->where('is_active', 1)
    ->first();
    
    if (!$stwa) { // Check if no active form exists
        return back()->withErrors(['error' => 'No active forms found for this state.']);
    }
    
    $pdfViewName = null;
    
    $form_name = $stwa->html_form_name; 
    $directory_name = $stwa->directory_name;
    
    $pdfViewName = "{$directory_name}.{$form_name}";
    
    

    if (!$pdfViewName) {
        return back()->withErrors(['error' => 'No matching form found.']);
    }

    // Convert detailsData to collection if it's an array
    $detailsData = collect($detailsData);

    if ($detailsData->isEmpty()) {
        return back()->withErrors(['error' => 'No records found for the given date range.']);
    }

    // Prepare data for the PDF view
    $pdfData = [
        'details' => $detailsData,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ];

        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a3', 'landscape')
        ->output();
     // Define the S3 path for the PDF
     $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Accidant.pdf";

    // Upload the PDF content to S3
    $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

    // Check if the upload was successful
    if ($uploadResult['success']) {
        // Insert a new record into the CompanyWiseBulkUpload table
        CompanyWiseBulkUpload::create([
            'company_id'     => $companyId,
            'entity_id'      => $entityId,
            'branch_id'      => $branchId,
            'state_id'       => $stateId,
            'document_type'  => 'Accidant',
            'month_year'     => $year . '-' . sprintf('%02d', $month),
            'document_file_path' => $s3Path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        // Handle the upload failure
        $errorFile['name'] = $fileData['document_type'];
    }

    // Return a JSON response with the upload status
    return response()->json([
        'status'  => $uploadResult['success'] ? 'success' : 'failed',
        'message' => $uploadResult['success']
            ? 'Accidant Register PDF uploaded successfully to S3 bucket.'
            : 'Failed to upload Accidant Register PDF.',
        's3Path'  => $uploadResult['path'],
        'url'     => $uploadResult['url'],
    ]);
}

    public function generateforformTNFUDate($company, $entity, $branch, $year, $state_id)
    {
        $stwa = StateWiseAllForms::where('state_id', $state_id)
        ->where('form_prefix', 'LIKE', '%FU%')
        ->where('is_active', 1)
        ->first();

        if (!$stwa) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        if (!$pdfViewName) {
            return back()->withErrors(['error' => 'No matching form found.']);
        }

        $FHEDCData = collect();
        if ($stwa->form_prefix === "TNFU") {
            $FHEDCData = $this->AllPdfGenrationForms->getDetailsTNFU($stwa->form_prefix, $branch, $year, $state_id);
        }

        if ($FHEDCData->isEmpty()) {
            return back()->withErrors(['error' => 'No relevant data found for PDF generation.']);
        }

        // Convert collection to array for PDF generation
        $pdfData = [
            'page' => $pdfViewName,
            'FHEDCData' => $FHEDCData->toArray(),
            'is_pdf' => true,
        ];

        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
        ->setPaper('a2', 'landscape')
        ->output();
        // Define the S3 path for the PDF
        $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/year_{$year}/{$stwa->form_prefix }FormU.pdf";
        // Upload the PDF content to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);

        // Check if the upload was successful
        if ($uploadResult['success']) {
            // Insert a new record into the CompanyWiseBulkUpload table
            CompanyWiseBulkUpload::create([
                'company_id'     => $company,
                'entity_id'      => $entity,
                'branch_id'      => $branch,
                'state_id'       => $state_id,
                'document_type' => "{$stwa->form_prefix} FormU",
                'month_year'     => $year,
                'document_file_path' => $s3Path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            // Handle the upload failure
            $errorFile['name'] = $fileData['document_type'];
        }

        // Return a JSON response with the upload status
        return response()->json([
            'status'  => $uploadResult['success'] ? 'success' : 'failed',
            'message' => $uploadResult['success']
                ? "{$stwa->form_prefix} FormU PDF uploaded successfully to S3 bucket."
                : 'Failed to upload FormU PDF.',
            's3Path'  => $uploadResult['path'],
            'url'     => $uploadResult['url'],
        ]);
        

    }
    public function mainFormU($company, $entity, $branch, $year, $state_id){
        $stwa = StateWiseAllForms::where('state_id', $state_id)
        ->where('form_prefix', 'LIKE', '%KAFU%')
        ->where('is_active', 1)
        ->first();
        if( $stwa){
            $collectedData = $this->generateformUpdf($company, $entity, $branch, $year, $state_id);

        }else{
            $collectedData = $this->generateforformTNFUDate($company, $entity, $branch, $year, $state_id);
        }
        
    }

    public function generateformUpdf($company, $entity, $branch, $year, $state_id)
    {

        $collectedData = $this->AllPdfGenrationForms->formUData($state_id, $branch, $year);


            $holidayCount = DB::table('company_holidays_list')
                ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
                ->where('company_holidays_list.branch_id', $branch)
                ->where('company_holidays_list.is_active', 1)
                ->whereYear('master_holidays.date', $year)
                ->count();

            $totalHolidays = $holidayCount;
            $isLeapYear = Carbon::createFromDate($year, 1, 1)->isLeapYear();
            $totalDays = $isLeapYear ? 366 : 365;


            $totalSundays = 0;
            $totalSaturdays = 0;
            $sundays = [];
            $saturdays = [];

            for ($month = 1; $month <= 12; $month++) {
                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $date = Carbon::createFromDate($year, $month, $day);
                    $dayName = $date->format('l');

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
                'page' => 'pdfformate.pdfformU',
                'is_pdf' => true,
            ];

        $pdfContent = PDF::loadView('pdfformate.pdfformU', $pdfData)
        ->setPaper('a2', 'landscape')
        ->output();
        // Define the S3 path for the PDF
        $s3Path = "State_{$state_id}/Company_{$company}/Entity_{$entity}/Branch_{$branch}/year_{$year}/KAFormU.pdf";
        // Upload the PDF content to S3
        $uploadResult = S3UploadHelper::uploadToCustomBucket($pdfContent, $s3Path);
    
        // Check if the upload was successful
        if ($uploadResult['success']) {
            // Insert a new record into the CompanyWiseBulkUpload table
            CompanyWiseBulkUpload::create([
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
        } else {
            // Handle the upload failure
            $errorFile['name'] = $fileData['document_type'];
        }
    
        // Return a JSON response with the upload status
        return response()->json([
            'status'  => $uploadResult['success'] ? 'success' : 'failed',
            'message' => $uploadResult['success']
                ? "FormU PDF uploaded successfully to S3 bucket."
                : 'Failed to upload FormU PDF.',
            's3Path'  => $uploadResult['path'],
            'url'     => $uploadResult['url'],
        ]);
            
            // Generate the PDF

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
    $advance = $this->generateadvanceAmount($companyId, $entityId, $branchId, $stateId, $month, $year);
    if ($advance) {
        $results['success']['advance'] = $advance;
    } else {
        $results['failed'][] = 'Advance form not generated';
    }

    // Child Labour PDF
    $childlabour = $this->generateChildLabourForm($companyId, $entityId, $branchId, $month, $year, $stateId);
    if ($childlabour) {
        $results['success']['childlabour'] = $childlabour;
    } else {
        $results['failed'][] = 'Child Labour form not generated';
    }

    // Suspension PDF
    $suspension = $this->generateSuspesion($companyId, $entityId, $branchId, $stateId, $month, $year);
    if ($suspension) {
        $results['success']['suspension'] = $suspension;
    } else {
        $results['failed'][] = 'Suspension form not generated';
    }

    // Maternity PDF
    $maternity = $this->generatematernitypdf($companyId, $entityId, $branchId, $month, $year, $stateId);
    if ($maternity) {
        $results['success']['maternity'] = $maternity;
    } else {
        $results['failed'][] = 'Maternity form not generated';
    }

    $formb = $this->generateFormB($companyId, $entityId, $branchId, $month, $year, $stateId);
    if ($formb) {
        $results['success']['formb'] = $formb;
    } else {
        $results['failed'][] = 'FormB form not generated';
    }

    $easeOfCompliances = $this->generateCompliancePdf($companyId, $entityId, $branchId, $stateId, $month, $year);
    if ($easeOfCompliances) {
        $results['success']['formb'] = $easeOfCompliances;
    } else {
        $results['failed'][] = 'Ease of Compliances form not generated';
    }

    $lwfMonthly = $this->generatelwfpdf($companyId, $entityId, $branchId, $stateId, $month, $year);
    if ($lwfMonthly) {
        $results['success']['formb'] = $lwfMonthly;
    } else {
        $results['failed'][] = 'LWF Monthly form not generated';
    }

    $workmen = $this->generateWorkmen($companyId, $entityId, $branchId, $stateId, $month, $year);
    if ($workmen) {
        $results['success']['workmen'] = $workmen;
    } else {
        $results['failed'][] = 'Workmen form not generated';
    }

    $attendance = $this->generateAttendancePdf($companyId, $entityId, $branchId, $month, $year, $stateId);
    if ($attendance) {
        $results['success']['attendance'] = $attendance;
    } else {
        $results['failed'][] = 'attendance form not generated';
    }

    $pay = $this->generatePayRegPdf($companyId, $entityId, $branchId, $month, $year, $stateId);
    if ($pay) {
        $results['success']['pay'] = $pay;
    } else {
        $results['failed'][] = 'pay form not generated';
    }

    $nfhForm = $this->generatenfpdf($companyId, $entityId, $branchId, $month, $year, $stateId);
    if ($nfhForm) {
        $results['success']['nfhForm'] = $nfhForm;
    } else {
        $results['failed'][] = 'NFH form not generated';
    }

    $ot = $this->generateotpdf($companyId, $entityId, $branchId, $month, $year, $stateId);
    if ($ot) {
        $results['success']['ot'] = $ot;
    } else {
        $results['failed'][] = 'OT form not generated';
    }


    $accidant = $this->generateAccidentRegister($companyId, $entityId, $branchId, $month, $year, $stateId);
    if ($accidant) {
        $results['success']['accidant'] = $accidant;
    } else {
        $results['failed'][] = 'accidant form not generated';
    }

    $formU = $this->mainFormU($companyId, $entityId, $branchId, $year, $stateId);
    if ($formU) {
        $results['success']['formU'] = $formU;
    } else {
        $results['failed'][] = 'FormU form not generated';
    }
    // Final response
    return response()->json([
        'message' => empty($results['failed']) ? 'All forms generated successfully' : 'Some forms failed to generate',
        's3_paths' => $results['success'],
        'failed' => $results['failed'],
    ]);
}


}
