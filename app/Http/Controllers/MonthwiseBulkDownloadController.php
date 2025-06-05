<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PDF;

use App\Models\StateWiseAllForms;
use App\Jobs\ProcessStateFormsJob;

use App\Models\AttendanceRegister;
use App\Helpers\S3UploadHelper;
use App\Models\CompanyWiseBulkUpload;
use App\Models\StateFormPdf;
use App\Models\PayRegister;

use App\Http\Controllers\CompanyHierarchyController;
use App\Http\Controllers\AllPdfGenrationForms;
use App\Http\Controllers\EaseCompliancePdfController;
use App\Http\Controllers\WorkmenForm1Controller;
use App\Http\Controllers\AccidentController;
use App\Http\Controllers\LeaveRegisterController;

class MonthwiseBulkDownloadController extends Controller
{
    protected $CompanyHierarchyController;
    protected $AllPdfGenrationForms;
    protected $EaseCompliancePdfController;
    protected $WorkmenForm1Controller;
    protected $AccidentController;
    protected $LeaveRegisterController;

    public function __construct(
        CompanyHierarchyController $CompanyHierarchyController,
        AllPdfGenrationForms $AllPdfGenrationForms,
        EaseCompliancePdfController $EaseCompliancePdfController,
        WorkmenForm1Controller $WorkmenForm1Controller,
        AccidentController $AccidentController,
        LeaveRegisterController $LeaveRegisterController
    ) {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->AllPdfGenrationForms = $AllPdfGenrationForms;
        $this->EaseCompliancePdfController = $EaseCompliancePdfController;
        $this->WorkmenForm1Controller = $WorkmenForm1Controller;
        $this->AccidentController = $AccidentController;
        $this->LeaveRegisterController = $LeaveRegisterController;
    }

    /**
     * Entry point: Validate request and dispatch job to generate PDFs
     */
    public function stores3anddatbase(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|integer',
            'company_entity_id' => 'required|integer',
            'branch_entity_id' => 'required|integer',
            'state_id' => 'required|integer',
            'month' => 'required|digits:2',
            'year' => 'required|digits:4',
        ]);

        $userId = optional($request->user())->id;
        if (!$userId) {
            return back()->withErrors(['error' => '❌ User not authenticated.']);
        }
    //     // Step 2: Extract validated data
    // $companyId = $validated['company_id'];
    // $entityId = $validated['company_entity_id'];
    // $branchId = $validated['branch_entity_id'];
    // $stateId = $validated['state_id'];
    // $month = $validated['month'];
    // $year = $validated['year'];
    // $userId = $request->user()->id;


        // List of PDF generation functions to call inside the job
        $functionNames = [
               'generateAttendancePdf',
               'generatePayRegPdf',
               'generateCompliancePdf',
               'generateLeaveRegisterFormX',
               'generateOtPdf',
               'generateChildLabourForm',
               'generatelwfpdf',
               'generatenfpdf',
               'generatematernitypdf',
               'generateWorkmen',
               'generateSuspesionPdf',
               'generateforformTNFUDatepdf',
                'generateTnlwf',
                'generateQuertelyFormB',
            // Add more as needed
        ];

        try {
            ProcessStateFormsJob::dispatch(
                $validated['company_id'],
                $validated['company_entity_id'],
                $validated['branch_entity_id'],
                $validated['month'],
                $validated['year'],
                $validated['state_id'],
                $userId,
                $functionNames
            );


            // $attendanceResult = $this->generateQuertelyFormB($companyId, $entityId, $branchId, $month, $year, $stateId, $userId);

            // dd($attendanceResult);
            return back()->with('success', '✅ Request accepted. You will be notified once it is completed.');
        } catch (\Exception $e) {
            Log::error('Failed to dispatch ProcessStateFormsJob', [
                'message' => $e->getMessage(),
                'user_id' => $userId,
            ]);
            return back()->withErrors(['error' => '❌ Something went wrong. Please contact admin.']);
        }
    }

    /**
     * Generate Compliance PDF
     */
    public function generateCompliancePdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
    {
        $monthYear = "{$year}-" . sprintf('%02d', $month);
        $detailsData = $this->EaseCompliancePdfController->fetchPayData($branchId, $monthYear, $stateId);

        if ($detailsData->isEmpty()) {
            return ['error' => "No form data available for Compliance PDF"];
        }

        $stwa = StateWiseAllForms::where('state_id', $stateId)
            ->where('form_prefix', 'LIKE', '%EC%')
            ->where('is_active', 1)
            ->first();

        if (!$stwa) {
            return ['error' => "No active compliance form found for this state"];
        }

        $pdfView = "{$stwa->directory_name}.{$stwa->html_form_name}";

        if (!view()->exists($pdfView)) {
            return ['error' => "View {$pdfView} does not exist"];
        }

        $pdfContent = PDF::loadView($pdfView, [
            'details' => $detailsData,
            'page' => $pdfView,
            'is_pdf' => true,
        ])->setPaper('a2', 'landscape')->output();

        $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/EaseOfCompliances.pdf";

        Storage::disk('public')->put($s3Path, $pdfContent);

        return [
            'path' => $s3Path,
            'form_name' => $stwa->html_form_name,
        ];
    }

    /**
     * Generate Leave Register Form X PDF
     */
    public function generateLeaveRegisterFormX($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
    {
        $detailsData = $this->LeaveRegisterController->fetchLeaveRegisterFormX($branchId, $year, $month);

        if (empty($detailsData)) {
            return ['error' => "No leave register data found"];
        }

        $detailsData = collect($detailsData);
        $monthName = Carbon::createFromFormat('m', $month)->format('F');
        $filteredData = $detailsData->only([$monthName]);

        $firstMonthEmployees = $filteredData->first();
        $firstEmployee = is_array($firstMonthEmployees) ? reset($firstMonthEmployees) : null;
        $stateFormId = $firstEmployee['state_id'] ?? $stateId;

        $stateForm = StateWiseAllForms::where('state_id', $stateFormId)
            ->where('form_prefix', 'LIKE', '%TNLR%')
            ->where('is_active', 1)
            ->first();

        if (!$stateForm) {
            return ['error' => "No active Leave Register form found"];
        }

        $pdfView = "{$stateForm->directory_name}.{$stateForm->html_form_name}";
        if (!view()->exists($pdfView)) {
            return ['error' => "View {$pdfView} does not exist"];
        }

        $pdfContent = PDF::loadView($pdfView, [
            'tnDetails' => $filteredData,
            'month' => $month,
            'page' => $pdfView,
            'is_pdf' => true,
        ])->setPaper('a3', 'landscape')->output();

        $s3Path = "State_{$stateFormId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/LeaveFormX.pdf";

        Storage::disk('public')->put($s3Path, $pdfContent);

        return [
            'path' => $s3Path,
            'form_name' => $stateForm->html_form_name,
        ];
    }




        

        public function generatenfpdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
    {
        $functionName = __FUNCTION__;

        // 1. Fetch NFH form data
        $detailsData = $this->AllPdfGenrationForms->nfFormData($branchId, $year, $month, $stateId);
        if (empty($detailsData)) {
            return ['error' => "{$functionName}: No data found to generate NFH form."];
        }

        // 2. Fetch active NFH form configuration
        $stateWiseForm = StateWiseAllForms::where('state_id', $stateId)
            ->where('form_prefix', 'LIKE', '%NF%')
            ->where('is_active', 1)
            ->first();

        if (!$stateWiseForm) {
            return ['error' => "{$functionName}: No active NFH form found for this state."];
        }

        $formName = $stateWiseForm->html_form_name;
        $directoryName = $stateWiseForm->directory_name;
        $pdfViewName = "{$directoryName}.{$formName}";

        // 3. Ensure view exists
        if (!view()->exists($pdfViewName)) {
            return ['error' => "{$functionName}: View '{$pdfViewName}' does not exist."];
        }

        // 4. Prepare data and generate PDF
        $pdfData = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        $pdfContent = PDF::loadView($pdfViewName, $pdfData)
            ->setPaper('a4', 'landscape')
            ->output();

        // 5. Define file path and upload to storage
        $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/NFHForm.pdf";
        Storage::disk('public')->put($s3Path, $pdfContent);

        // 6. Return result
        return [
            'path' => $s3Path,
            'form_name' => $formName,
        ];
    }
        public function generateWorkmen($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $functionName = __FUNCTION__;

            // 1. Format month-year
            $monthYear = Carbon::createFromDate($year, $month)->format('Y-m');

            // 2. Fetch workmen data
            $detailsData = collect($this->WorkmenForm1Controller->workmenData($branchId, $monthYear, $stateId));

            if ($detailsData->isEmpty()) {
                return ['error' => "{$functionName}: No records found for the given date range."];
            }

            // 3. Fetch the active Workmen form for the state
            $stateWiseForm = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%WM%')
                ->where('is_active', 1)
                ->first();

            if (!$stateWiseForm) {
                return ['error' => "{$functionName}: No active Workmen form found for this state."];
            }

            $formName = $stateWiseForm->html_form_name;
            $directoryName = $stateWiseForm->directory_name;
            $pdfViewName = "{$directoryName}.{$formName}";

            if (!view()->exists($pdfViewName)) {
                return ['error' => "{$functionName}: The view '{$pdfViewName}' does not exist."];
            }

            // 4. Prepare data for the PDF
            $pdfData = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];

            // 5. Generate PDF
            $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                ->setPaper('a4', 'landscape')
                ->output();

            // 6. Define the storage path
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/WorkmenForm1.pdf";

            // 7. Upload the PDF to storage
            Storage::disk('public')->put($s3Path, $pdfContent);

            // 8. Return result
            return [
                'path' => $s3Path,
                'form_name' => $formName,
            ];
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
    Storage::disk('public')->put($s3Path, $pdfContent);

        return [
            'path' => $s3Path,
            'form_name' => $formInfo->html_form_name,
        ];
  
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
            Storage::disk('public')->put($s3Path, $pdfContent);

                return [
                    'path' => $s3Path,
                    'form_name' => $stwa->html_form_name,
                ];           
        }


         public function generateMultipleLwLjLqPdfs($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
            {
                $functionName = __FUNCTION__;
                $savedPaths = [];

                // Fetch active forms with prefixes LW, LJ, LQ
                $forms = StateWiseAllForms::where('state_id', $stateId)
                    ->where(function($query) {
                        $query->where('form_prefix', 'LIKE', '%LW%')
                            ->orWhere('form_prefix', 'LIKE', '%LJ%')
                            ->orWhere('form_prefix', 'LIKE', '%QF%');
                    })
                    ->where('is_active', 1)
                    ->get();

                if ($forms->isEmpty()) {
                    return ['error' => "{$functionName}: No active forms found for LW, LJ, or LQ prefixes."];
                }

                foreach ($forms as $form) {
                    $formName = $form->html_form_name;
                    $directoryName = $form->directory_name;
                    $pdfViewName = "{$directoryName}.{$formName}";

                    // Check if view exists
                    if (!view()->exists($pdfViewName)) {
                        // Skip this form if view does not exist
                        continue;
                    }

                    // Get data for this form, you might need to adapt this method according to your data fetching logic
                    // For example, you might have different methods for each form prefix.
                    $detailsData = $this->AllPdfGenrationForms->generatelwfpdf($form->form_prefix, $branchId, $year, $month, $stateId);

                    if (empty($detailsData)) {
                        // Skip if no data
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

                    // Define storage path, e.g. you can customize name by form prefix or form name
                    $fileName = "{$form->form_prefix}_Form_{$month}_{$year}.pdf";
                    $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/{$fileName}";

                    // Save PDF to storage
                    Storage::disk('public')->put($s3Path, $pdfContent);

                    // Add to saved paths array
                    $savedPaths[] = [
                        'path' => $s3Path,
                        'form_name' => $formName,
                    ];
                }

                // Extract all form names in an array
                $formNames = array_map(fn($item) => $item['form_name'], $savedPaths);
                return [
                    'paths' => $savedPaths,
                    'form_name' => $formNames,
                ];
            }




                                
                public function generateTnlwf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
            {
                $functionName = __FUNCTION__;

                // 1. Fetch the first active form with prefix LW
                $form = StateWiseAllForms::where('state_id', $stateId)
                    ->where('form_prefix', 'LIKE', '%LW%')
                    ->where('is_active', 1)
                    ->first();

                if (!$form) {
                    return ['error' => "{$functionName}: No active form found with prefix LW."];
                }

                $formName = $form->html_form_name;
                $prefix = $form->form_prefix;
                $directoryName = $form->directory_name;
                $pdfViewName = "{$directoryName}.{$formName}";

                if (!view()->exists($pdfViewName)) {
                    return ['error' => "{$functionName}: The view '{$pdfViewName}' does not exist."];
                }

                // 2. Get data using dynamic method
                $reportData = $this->AllPdfGenrationForms->generatelwfpdftn($branchId, $year, $month, $prefix, $stateId);

                if (empty($reportData)) {
                    return ['error' => "{$functionName}: No report data available for form {$prefix}."];
                }

                $pdfData = [
                    'details' => $reportData,
                    'page' => $pdfViewName,
                    'is_pdf' => true,
                ];

                // 3. Generate PDF
                $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                    ->setPaper('a4', 'landscape')
                    ->output();

                // 4. Define S3 path
                $fileName = "{$prefix}_Form_{$month}_{$year}.pdf";
                $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/{$fileName}";

                // 5. Store PDF
                Storage::disk('public')->put($s3Path, $pdfContent);
                return [
                    'path' => $s3Path,
                    'form_name' => $formName,
                ];
            }



                public function generateQuertelyFormB($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
            {
                $functionName = __FUNCTION__;

                // 1. Fetch the data for Form B
                $detailsData = $this->AllPdfGenrationForms->fetchFormBData($branchId, $year);

                if (empty($detailsData)) {
                    return ['error' => "{$functionName}: No Form B data found for the given branch and year."];
                }

                // 2. Fetch active Quarterly Form B configuration
                $stwa = StateWiseAllForms::where('state_id', $stateId)
                    ->where('form_prefix', 'LIKE', '%QF%')
                    ->where('is_active', 1)
                    ->first();

                if (!$stwa) {
                    return ['error' => "{$functionName}: No active Quarterly Form B template found for this state."];
                }

                $formName = $stwa->html_form_name;
                $prefix = $stwa->form_prefix;
                $directoryName = $stwa->directory_name;
                $pdfViewName = "{$directoryName}.{$formName}";

                if (!view()->exists($pdfViewName)) {
                    return ['error' => "{$functionName}: The view '{$pdfViewName}' does not exist."];
                }

                // 3. Prepare data for PDF
                $pdfData = [
                    'detailsData' => $detailsData,
                    'year' => $year,
                    'page' => $pdfViewName,
                    'is_pdf' => true,
                ];

                // 4. Generate PDF content
                $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                    ->setPaper('a4', 'landscape')
                    ->output();

                // 5. Define file name and S3 path
                $fileName = "{$prefix}_Form_{$month}_{$year}.pdf";
                $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/{$fileName}";

                // 6. Store the PDF
                Storage::disk('public')->put($s3Path, $pdfContent);
                // 7. Return path and form name
                return [
                    'path' => $s3Path,
                    'form_name' => $formName,
                ];
            }




            public function generatematernitypdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
            {
                $functionName = __FUNCTION__;

                // 1. Get eligible female employees
                $employees = DB::table('attendance_register')
                    ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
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

                // 2. Get active maternity form configuration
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

                $savedpath = [];

                // 3. Loop through each employee to generate PDFs
                foreach ($employees as $employee) {
                    $employeeId = $employee->employee_id;

                    // Fetch individual maternity form data
                    $detailsData = $this->AllPdfGenrationForms->maternityFormData($branchId, $employeeId, $year, $stateId);

                    if (empty($detailsData)) {
                        continue;
                    }

                    $pdfData = [
                        'details' => $detailsData,
                        'page' => $pdfViewName,
                        'is_pdf' => true,
                    ];

                    // Generate PDF
                    $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                        ->setPaper('a4', 'landscape')
                        ->output();

                    // Define path
                    $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/{$employeeId}_maternityForm.pdf";

                    // Save PDF and store path
                    Storage::disk('public')->put($s3Path, $pdfContent);
                    $savedpath[] = $s3Path;
                }

                return [
                    'path' => $savedpath,
                    'form_name' => $stwa->html_form_name,
                ];
            }



          



        public function generatePayRegPdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $functionName = __FUNCTION__;

            // 1. Get pay cycle info
            $payCycles = PayRegister::whereMonth('pay_register.monthly_start_date', $month)
                ->whereYear('pay_register.monthly_start_date', $year)
                ->where('pay_register.is_active', 1)
                ->where('pay_register.branch_entity_id', $branchId)
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
                ->where('company_branch.is_active', 1)
                ->select('pay_register.monthly_start_date', 'pay_register.monthly_end_date', 'company_branch.branch_prefix')
                ->groupBy('pay_register.monthly_start_date', 'pay_register.monthly_end_date', 'company_branch.branch_prefix')
                ->first();


            if (!$payCycles) {
                return ['error' => "{$functionName}: No pay register cycle data found for this branch/month/year."];
            }

            // 2. Parse cycle data
            $startDate = Carbon::parse($payCycles->monthly_start_date);
            $endDate = Carbon::parse($payCycles->monthly_end_date);
            $branchCode = $payCycles->branch_prefix;

            // 3. Fetch data from helper (fetchPayData)
            $detailsData = $this->AllPdfGenrationForms->fetchPayData('payreg', $branchId, $startDate, $endDate, $branchCode);

            if ($detailsData->isEmpty()) {
                return ['error' => "{$functionName}: No data returned from fetchPayData."];
            }

            // 4. Process data if needed
            $detailsData = $this->AllPdfGenrationForms->harayaPayReg($detailsData);

            // 5. Gender-wise count
            $maleCount = $detailsData->where('gender', 'male')->count();
            $femaleCount = $detailsData->where('gender', 'female')->count();
            // 6. Get form info
            $formInfo = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%PR%')
                ->where('is_active', 1)
                ->first();

            if (!$formInfo) {
                return ['error' => "{$functionName}: No active Pay Register form found for this state."];
            }

            // 7. Get view
            $pdfViewName = "{$formInfo->directory_name}.{$formInfo->html_form_name}";
            if (!view()->exists($pdfViewName)) {
                return ['error' => "{$functionName}: View {$pdfViewName} does not exist."];
            }

            // 8. Generate date range
            $dates = [];
            $temp = clone $startDate;
            while ($temp <= $endDate) {
                $dates[] = $temp->format('d-m-Y');
                $temp->addDay();
            }

            // 9. Prepare data for PDF
            $data = [
                'details' => $detailsData,
                'malecount' => $maleCount,
                'femalecount' => $femaleCount,
                'dates' => $dates,
                'is_pdf' => true,
            ];

            // 10. Generate PDF
            $pdfContent = PDF::loadView($pdfViewName, $data)
                ->setPaper('a1', 'landscape')
                ->output();

            // 11. Define S3/public path
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/PayRegister.pdf";

            // 12. Save PDF
            Storage::disk('public')->put($s3Path, $pdfContent);
            // 13. Return path info
            return [
                'path' => $s3Path,
                'form_name' => 'PayRegister',
            ];
        }


    /**
     * Generate Attendance PDF(s) - can be multiple per month depending on attendance cycles
     */



     


   public function generateAttendancePdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
{
    $functionName = 'generateAttendancePdf'; 

    // Step 1: Get one attendance cycle
    $attendance = AttendanceRegister::whereMonth('attendance_register.monthly_start_date', $month)
        ->whereYear('attendance_register.monthly_start_date', $year)
        ->where('attendance_register.is_active', 1)
        ->where('attendance_register.branch_entity_id', $branchId)
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
        ->where('company_branch.is_active', 1)
        ->select('attendance_register.monthly_start_date', 'attendance_register.monthly_end_date', 'company_branch.branch_prefix')
        ->groupBy('attendance_register.monthly_start_date', 'attendance_register.monthly_end_date', 'company_branch.branch_prefix')
        ->first();

    if (!$attendance) {
        return ['error' => "{$functionName}: No attendance data found for this branch/month/year."];
    }

    // Step 2: Parse cycle data
    $startDateCycle = Carbon::parse($attendance->monthly_start_date);
    $endDateCycle = Carbon::parse($attendance->monthly_end_date);
    $branchCode = $attendance->branch_prefix;

    // Step 3: Get employee attendance details
    $dataFetched = $this->AllPdfGenrationForms->fetchAttendanceData(
        'attendance',
        $branchId,
        $startDateCycle,
        $endDateCycle,
        $branchCode
    );

    if (empty($dataFetched) || empty($dataFetched['attendanceData']) || $dataFetched['attendanceData']->isEmpty()) {
        return ['error' => "{$functionName}: No attendance details found for this cycle."];
    }

    // Step 4: Get state form view info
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

    // Step 5: Prepare PDF data
    $dates = [];
    $tempDate = $startDateCycle->copy();
    while ($tempDate <= $endDateCycle) {
        $dates[] = $tempDate->format('d-m-Y');
        $tempDate->addDay();
    }

    $employeeIds = $dataFetched['attendanceData']->pluck('emp_comapny_job_id');

    $dailyAttendance = DB::table('daily_attendance_register')
        ->whereIn('employee_id', $employeeIds)
        ->whereBetween('attendance_date', [$startDateCycle, $endDateCycle])
        ->orderBy('employee_id')
        ->orderBy('attendance_date')
        ->get()
        ->groupBy('employee_id');

    $pdfData = [
        'details' => $dataFetched['attendanceData'],
        'dates' => $dates,
        'dailyAttendance' => $dailyAttendance,
        'dailyPCounts' => $dataFetched['dailyPCounts'] ?? [],
        'totalPayableDays' => $dataFetched['totalPayableDays'] ?? 0,
        'salaryData' => $dataFetched['salaryData'] ?? [],
        'totalOtHours' => $dataFetched['totalOtHours'] ?? 0,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ];

    // Step 6: Generate PDF
    $pdf = PDF::loadView($pdfViewName, $pdfData)->setPaper('a1', 'landscape');
    $pdfContent = $pdf->output();

    // Step 7: Create S3 path (can allow duplicates by including timestamp)
    $timestamp = now()->format('His'); // or use uniqid()
    $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Attendance.pdf";

    Storage::disk('public')->put($s3Path, $pdfContent);

    return [
        'path' => $s3Path,
        'form_name' => 'Attendance',
        'message' => 'Attendance PDF generated and stored successfully.'
    ];
}











        public function generateSuspesionPdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            $functionName = __FUNCTION__;
            $date = Carbon::create($year, $month, 1);
            $suspensionDate = $date->format('Y-m');
            // 1. Fetch suspension data
            $detailsData = $this->AllPdfGenrationForms->supensionData($branchId, $suspensionDate);
            $data = $detailsData->first();

            if ($data) {
                $detailsData = collect($detailsData);
                $data = ['details' => $detailsData];
            } else {
                $detailsNillData = $this->AllPdfGenrationForms->supensionNillData($branchId, $stateId);
                $detailsNillData = collect($detailsNillData);
                $data = ['details' => $detailsNillData];
            }

            // 2. Fetch active form config
            $stwa = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%SF%')
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return ['error' => "{$functionName}: No active suspension form template found for this state."];
            }

            $formName = $stwa->html_form_name;
            $directoryName = $stwa->directory_name;
            $pdfViewName = "{$directoryName}.{$formName}";

            if (!view()->exists($pdfViewName)) {
                return ['error' => "{$functionName}: The view '{$pdfViewName}' does not exist."];
            }

            // 3. Prepare data for PDF
            $data = array_merge($data, [
                'monthyear' => $suspensionDate,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ]);
            // 4. Generate PDF
            $pdfContent = PDF::loadView($pdfViewName, $data)
                ->setPaper('a4', 'landscape')
                ->output();

            // 5. Define a generic PDF name (since $employeeId is removed)
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/suspension_form.pdf";

            Storage::disk('public')->put($s3Path, $pdfContent);

            return [
                'path' => $s3Path,
                'form_name' => $stwa->html_form_name,
            ];
        }

                public function generateforformTNFUDatepdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
                {
                    $functionName = __FUNCTION__; // Always define this for error messages

                    // 1. Get form configuration
                    $stwa = StateWiseAllForms::where('state_id', $stateId)
                        ->where('form_prefix', 'LIKE', '%FU%')
                        ->where('is_active', 1)
                        ->first();

                    if (!$stwa) {
                        return ['error' => "{$functionName}: No active FU form template found for this state."];
                    }

                    $formName = $stwa->html_form_name;
                    $directoryName = $stwa->directory_name;
                    $prefix = $stwa->form_prefix;

                    $pdfViewName = "{$directoryName}.{$formName}";

                    if (!view()->exists($pdfViewName)) {
                        return ['error' => "{$functionName}: The view '{$pdfViewName}' does not exist."];
                    }

                    // 2. Get data for TNFU
                    $FHEDCData = collect();

                    if ($prefix === "TNFU") {
                        $FHEDCData = $this->AllPdfGenrationForms->getDetailsTNFU($prefix, $branchId, $year, $stateId);
                    }

                    // 3. If no data, fetch default info
                    if ($FHEDCData->isEmpty()) {
                        $FHEDCData = DB::table('company_branch as cb')
                            ->join('company_entity as ce', 'cb.company_entity_id', '=', 'ce.company_entity_id')
                            ->join('company as c', 'ce.company_id', '=', 'c.company_id')
                            ->join('states as s', 'c.state_id', '=', 's.id')
                            ->where('cb.branch_entity_id', $branchId)
                            ->where('s.id', $stateId)
                            ->select(
                                'c.company_name',
                                'cb.branch_address',
                                'cb.location_code',
                                's.state_name',
                                'cb.reg_no'
                            )
                            ->get();
                    }

                    // 4. Prepare data for PDF
                    $data = [
                        'page' => $pdfViewName,
                        'FHEDCData' => $FHEDCData->toArray(),
                        'is_pdf' => true,
                    ];

                    // 5. Generate PDF
                    $pdfContent = PDF::loadView($pdfViewName, $data)
                        ->setPaper('a2', 'landscape')
                        ->output();

                    // 6. Store to S3 with a descriptive filename
                    $fileName = "{$prefix}_form.pdf";
                    $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/{$fileName}";

                    Storage::disk('public')->put($s3Path, $pdfContent);
                    return [
                        'path' => $s3Path,
                        'form_name' => $stwa->html_form_name,
                    ];
                }





}
