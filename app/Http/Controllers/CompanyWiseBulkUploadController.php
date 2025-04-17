<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use App\Models\StateWiseAllForms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use PDF;

class CompanyWiseBulkUploadController extends Controller
{
    protected $CompanyHierarchyController;
    protected $AllPdfGenrationForms;

    // Constructor for injecting dependencies
    public function __construct(CompanyHierarchyController $CompanyHierarchyController, AllPdfGenrationForms $AllPdfGenrationForms)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->AllPdfGenrationForms = $AllPdfGenrationForms;
    }

    public function index(Request $request)
    {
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


    
    public function generateChildLabourForm($prefix, $branch_entity_id, $month_year, $state_id)
    {
        // Retrieve the data for the form
        $detailsData = $this->AllPdfGenrationForms->childLabour($branch_entity_id, $month_year, $state_id);
    
        // Get the active form for the state and prefix
        $stwa = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', $prefix)
            ->where('is_active', 1)
            ->first();
    
        if (!$stwa) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }
    
        // Retrieve form details like form name and directory
        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";
    
        // Check if the view exists
        if (!view()->exists($pdfViewName)) {
            return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
        }
    
        // Prepare the data to be passed to the view
        $data = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
            'state_id' => $state_id, // Ensure state_id is available for later use
        ];
    
        // Generate the PDF
        $pdf = PDF::loadView($pdfViewName, $data)
            ->setPaper('a1', 'landscape');  // Setting the paper size and orientation
    
        // Define the file path for temporary storage
        $pdfPath = storage_path('app/temp_pdf_file.pdf');
        file_put_contents($pdfPath, $pdf->output());
    
        // Define the S3 path for uploading
        $startDateCycle = \Carbon\Carbon::parse($month_year); // Assuming $month_year is a string like "2024-11"
        $s3Path = "State_{$state_id}/Company_{$branch_entity_id}/Entity_{$prefix}/Branch_{$branch_entity_id}/month_{$startDateCycle->format('m')}/year_{$startDateCycle->format('Y')}ChildLabourForm.pdf";
    
        // Upload PDF to S3
        $uploaded = Storage::disk('s3')->put($s3Path, file_get_contents($pdfPath));
    
        // Check if the upload was successful
        if ($uploaded) {
            // Delete the temporary file after uploading
            unlink($pdfPath);
            return response()->json(['message' => 'Child Labour Form PDF uploaded to S3 successfully.', 's3Path' => $s3Path]);
        } else {
            unlink($pdfPath); // Ensure temporary file is deleted even on failure
            return back()->withErrors(['error' => 'Failed to upload Child Labour Form PDF to S3.']);
        }
    }
    


    public function generateAttendancePdf($branchId, $date, $branchCode, $prefix)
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
    
        // Fetch attendance data
        $dataFetched = $this->AllPdfGenrationForms->fetchAttendanceData('attendance', $branchId, $startDateCycle, $endDateCycle, $branchCode);
        $detailsData = $dataFetched['attendanceData'];
        $dailyPCounts = $dataFetched['dailyPCounts'];
        $totalPayableDays = $dataFetched['totalPayableDays'];
        $salaryData = $dataFetched['salaryData'];
        $totalOtHours = $dataFetched['totalOtHours'];
    
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No attendance data found for the given criteria.']);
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
    
        // Generate daily attendance data
        $month = $startDateCycle->format('m');
        $year = $startDateCycle->format('Y');
        $employeeIds = $detailsData->pluck('emp_comapny_job_id');
        $dailyAttendance = DB::table('daily_attendance_register')
            ->whereIn('employee_id', $employeeIds)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->orderBy('employee_id')
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('employee_id');
    
        // Prepare data for PDF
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
    
        // Generate PDF
        $pdf = PDF::loadView($pdfData['page'], $pdfData)
            ->setPaper('a1', 'landscape');
    
        // Define file path and S3 upload path
        $pdfPath = storage_path('app/temp_pdf_file.pdf');
        file_put_contents($pdfPath, $pdf->output());
        $s3Path = "State_{$data['state_id']}/Company_{$branchCode}/Entity_{$prefix}/Branch_{$branchId}/month_{$month}/year_{$year}Attendance.pdf";
    
        // Upload PDF to S3
        $uploaded = Storage::disk('s3')->put($s3Path, file_get_contents($pdfPath));
    
        if ($uploaded) {
            // Delete temporary file after upload
            unlink($pdfPath);
            return response()->json(['message' => 'Attendance PDF uploaded to S3 successfully.', 's3Path' => $s3Path]);
        } else {
            unlink($pdfPath);
            return back()->withErrors(['error' => 'Failed to upload Attendance PDF to S3.']);
        }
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
}public function storeAttendanceJson(Request $request)
{
    $data = $request->only(['company_id', 'entity_id', 'branch_id', 'state_id', 'month', 'year']);

    // Save JSON to storage (example path: storage/app/attendance_data.json)
    $jsonPath = 'attendance_data.json';

    // Get existing data if any
    $existingData = [];
    if (Storage::exists($jsonPath)) {
        $existingData = json_decode(Storage::get($jsonPath), true);
    }

    // Add new data
    $existingData[] = $data;

    // Save back to file
    Storage::put($jsonPath, json_encode($existingData, JSON_PRETTY_PRINT));

    return response()->json(['message' => 'Stored successfully']);
}
}
