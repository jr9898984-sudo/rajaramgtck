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
    dd($request);

  
     $attendance = $this->getAttendance($request);
      $att = $attendance['attendance'];
        $request->merge([
            'start_date' => $att->start_date ?? null,
            'end_date'   => $att->end_date ?? null,
            // 'formtype' =>'BonusReg', 
            // 'form_prefix' =>'HRF2',
        ]);

// HaryanaController
// AllPdfGenrationForms
// DeductionRegisterController
//EaseCompliancePdfController
// 'formtype' =>'DeductionReg',
//             'form_prefix' =>'HRRD',
//  'formtype' =>'BonusReg', 
//             'form_prefix' =>'HRBR', HRFI HRF2

        $response = app(\App\Http\Controllers\AllPdfGenrationForms::class)
            ->Processdfgenerate($request);

        dd($response);


    // Step 1: Validate request inputs
    $validated = $request->validate([
        'company_id' => 'required|integer',
        'company_entity_id' => 'required|integer',
        'branch_entity_id' => 'required|integer',
        'state_id' => 'required|integer',
        'month' => 'required|digits:2',
        'year' => 'required|digits:4',
    ]);


    // Step 2: Get authenticated user ID
    $userId = optional($request->user())->id;
    $email = optional($request->user())->email;
    if (!$userId) {
        return back()->withErrors(['error' => '❌ User not authenticated.']);
    }
    // Step 1: Get all active records for the state
    $statewise = StateWiseAllForms::where('state_id', $validated['state_id'])
        ->where('is_active', 1)
        ->select('function_url_name', 'form_prefix')
        ->get();

    // Step 2: Group by form_prefix
    $functionsByPrefix = $statewise->groupBy('form_prefix')->mapWithKeys(function ($group, $prefix) {
        // Collect all function_url_name values for this prefix
        $allFunctions = $group->pluck('function_url_name')   // get function_url_name column
            ->filter()                                      // remove nulls
            ->flatMap(fn($item) => explode(',', $item))    // split comma-separated functions
            ->map(fn($f) => trim($f))                      // trim spaces
            ->unique()                                     // remove duplicates
            ->values();

        // Join into a single string
        return [$prefix => $allFunctions->implode(',')];
    });

    // Debug
    dd($functionsByPrefix);


    // Step 5: Dispatch job for PDF generation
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

        return back()->with('success', '✅ Request accepted.<br>📝 You will be notified via email: <strong>' . $email . '</strong> once it is completed.');
    } catch (\Exception $e) {
        Log::error('Failed to dispatch ProcessStateFormsJob', [
            'message' => $e->getMessage(),
            'user_id' => $userId,
        ]);
        return back()->withErrors(['error' => '❌ Something went wrong. Please contact admin.']);
    }
}


 
    protected function getAttendance(Request $request)
    {
        $attendance = DB::table('monthly_attendance_records')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'monthly_attendance_records.branch_entity_id')
            ->whereMonth('monthly_attendance_records.monthly_start_date', $request->month)
            ->whereYear('monthly_attendance_records.monthly_start_date', $request->year)
            ->where([
                ['monthly_attendance_records.branch_entity_id', $request->branch_entity_id],
                ['monthly_attendance_records.is_active', 1],
                ['company_branch.is_active', 1],
            ])
            ->select(
                'monthly_attendance_records.monthly_start_date as start_date',
                'monthly_attendance_records.monthly_end_date as end_date',
            )
            ->first();

        return [
                'attendance' => $attendance
            ];
    }


        protected function getPayReg(Request $request)
    {
        $Payreg = DB::table('pay_register')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
            ->whereMonth('pay_register.monthly_start_date', $request->month)
            ->whereYear('pay_register.monthly_start_date', $request->year)
            ->where([
                ['pay_register.branch_entity_id', $request->branch_entity_id],
                ['pay_register.is_active', 1],
                ['company_branch.is_active', 1],
            ])
            ->select(
                'pay_register.monthly_start_date as start_date',
                'pay_register.monthly_end_date as end_date',
            )
            ->first();

             return [
                     'Payreg' => $Payreg
                   ];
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
            ->where('form_prefix', 'LIKE', '%LR%')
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



        public function generateLeaveRegisterFormFPdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            // Fetch leave register data
            $detailsData = $this->LeaveRegisterController->fetchLeaveRegister($branchId,0, $year, $month);
            $detailsData = collect($detailsData); // Ensure it's a collection
            // Get active form for the state
            $stateForm = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%LR%')
                ->where('is_active', 1)
                ->first();

            if (!$stateForm) {
                return ['error' => "No active Leave Register form found"];
            }

            $pdfView = "{$stateForm->directory_name}.{$stateForm->html_form_name}";

            if (!view()->exists($pdfView)) {
                return ['error' => "View {$pdfView} does not exist"];
            }

            // Generate PDF
            $pdfContent = PDF::loadView($pdfView, [
                'details' => $detailsData,
                'page' => $pdfView,
                'is_pdf' => true,
            ])->setPaper('a3', 'landscape')->output();

            // Build S3 path
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/LeaveFormF.pdf";

            // Upload PDF to storage
            Storage::disk('public')->put($s3Path, $pdfContent);

            return [
                'path' => $s3Path,
                'form_name' => $stateForm->html_form_name,
            ];
        }




          public function generateLeaveRegisterFormHPdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            // Fetch leave register data
            $detailsData = $this->LeaveRegisterController->fetchLeaveRegister($branchId,0, $year, $month);
            $detailsData = collect($detailsData); // Ensure it's a collection
            // Get active form for the state
            $stateForm = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%LR%')
                ->where('is_active', 1)
                ->first();

            if (!$stateForm) {
                return ['error' => "No active Leave Register form found"];
            }

            $pdfView = "{$stateForm->directory_name}.{$stateForm->html_form_name}";

            if (!view()->exists($pdfView)) {
                return ['error' => "View {$pdfView} does not exist"];
            }

            // Generate PDF
            $pdfContent = PDF::loadView($pdfView, [
                'details' => $detailsData,
                'page' => $pdfView,
                'is_pdf' => true,
            ])->setPaper('a3', 'landscape')->output();

            // Build S3 path
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/LeaveFormF.pdf";

            // Upload PDF to storage
            Storage::disk('public')->put($s3Path, $pdfContent);

            return [
                'path' => $s3Path,
                'form_name' => $stateForm->html_form_name,
            ];
        }


                
        public function generateAccidentRegister($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
        {
            // 1. Fetch accident data
            $detailsData = $this->AccidentController->accidentData($branchId, $month);
            $detailsData = collect($detailsData);

            if ($detailsData->isEmpty()) {
                return ['error' => "No active Accident form data found"];
            }

            // 2. Fetch active accident form config
            $stateForm = StateWiseAllForms::where('state_id', $stateId)
                ->where('form_prefix', 'LIKE', '%AC%')
                ->where('is_active', 1)
                ->first();

            if (!$stateForm) {
                return ['error' => "No active Accident form configuration found"];
            }

            // 3. Get view path
            $pdfView = "{$stateForm->directory_name}.{$stateForm->html_form_name}";

            if (!view()->exists($pdfView)) {
                return ['error' => "View '{$pdfView}' does not exist"];
            }

            // 4. Generate PDF
            $pdfContent = PDF::loadView($pdfView, [
                'details' => $detailsData,
                'page' => $pdfView,
                'is_pdf' => true,
            ])->setPaper('a3', 'landscape')->output();

            // 5. Define S3 path
            $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/Accident_Form.pdf";

            // 6. Upload to storage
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
                        'title_name' => $stwa->form_name ?? '',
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

    $employeeIds = $dataFetched['attendanceData']->pluck('employee_personal_id');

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


                public function generateadvanceAmountpdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
                {
                    $functionName = __FUNCTION__;
                    
                    // Format the advance date as YYYY-MM
                    $advanceDate = Carbon::create($year, $month, 1)->format('Y-m');

                    // 1. Fetch advance amount data
                    $detailsData = $this->AllPdfGenrationForms->advanceAmountData($branchId, $advanceDate);
                    $detailsData = collect($detailsData); // Ensure it's a collection
                    if ($detailsData->isEmpty()) {
                        return ['error' => "{$functionName}: No form data available for the given parameters."];
                    }

                    // 2. Get active form configuration for Advance Amount
                    $stateForm = StateWiseAllForms::where('state_id', $stateId)
                        ->where('form_prefix', 'LIKE', '%AD%')
                        ->where('is_active', 1)
                        ->first();

                    if (!$stateForm) {
                        return ['error' => "{$functionName}: No active Advance Amount form template found for this state."];
                    }

                    $pdfView = "{$stateForm->directory_name}.{$stateForm->html_form_name}";

                    if (!view()->exists($pdfView)) {
                        return ['error' => "{$functionName}: The view '{$pdfView}' does not exist."];
                    }

                    // 3. Prepare data and generate the PDF
                    $pdfContent = PDF::loadView($pdfView, [
                        'details' => $detailsData,
                        'page' => $pdfView,
                        'is_pdf' => true,
                    ])->setPaper('a2', 'landscape')->output();

                    // 4. Define S3 path and save
                    $fileName = "AdvanceAmountForm.pdf";
                    $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/{$fileName}";

                    Storage::disk('public')->put($s3Path, $pdfContent);
                    // 5. Return response
                    return [
                        'path' => $s3Path,
                        'form_name' => $stateForm->html_form_name,
                    ];
                }

                  public function generateFormUpdf($companyId, $entityId, $branchId, $month, $year, $stateId, $userId)
            {
                $functionName = __FUNCTION__;

                // 1. Fetch the data for Form B

                $collectedData = $this->AllPdfGenrationForms->formUData($stateId, $branchId, $year);
                if (empty($collectedData)) {
                    return ['error' => "{$functionName}: No Form B data found for the given branch and year."];
                }

                // 2. Fetch active Quarterly Form B configuration
                $stwa = StateWiseAllForms::where('state_id', $stateId)
                    ->where('form_prefix', 'LIKE', '%FU%')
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

                $holidayCount = DB::table('company_holidays_list')
                    ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
                    ->where('company_holidays_list.branch_id', $branchId)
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

                // Fetch all holiday dates
                $holidayDates = DB::table('company_holidays_list')
                    ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
                    ->where('company_holidays_list.branch_id', $branchId)
                    ->where('company_holidays_list.is_active', 1)
                    ->whereYear('master_holidays.date', $year)
                    ->pluck('master_holidays.date')
                    ->map(fn($date) => Carbon::parse($date)->toDateString())
                    ->toArray();

                // Working days
                $workingDays = [];
                for ($dayNumber = 0; $dayNumber < $totalDays; $dayNumber++) {
                    $date = Carbon::createFromDate($year, 1, 1)->addDays($dayNumber);

                    if (!in_array($date->toDateString(), $holidayDates) && !$date->isWeekend()) {
                        $workingDays[] = $date->format('Y-m-d');
                    }
                }

                $totalWorkingDays = count($workingDays);
                $totalNonWorkingDays = $totalDays - $totalWorkingDays;

                // Absences/OT Counters
                $totalMaleAbsencesYear = 0;
                $totalFemaleAbsencesYear = 0;
                $total_male_ot = 0;
                $total_female_ot = 0;

                // Merge Payroll and Attendance
                $mergedData = [];
                foreach ($collectedData['payrollData'] as $month => $monthData) {
                    foreach ($monthData as $day => $payroll) {
                        $attendance = $collectedData['attendanceData'][$month][$day] ?? null;

                        if ($attendance) {
                            $totalMaleAbsencesYear += $attendance['totalMaleAbsences'] ?? 0;
                            $totalFemaleAbsencesYear += $attendance['totalFemaleAbsences'] ?? 0;
                            $total_male_ot += $attendance['total_male_ot'] ?? 0;
                            $total_female_ot += $attendance['total_female_ot'] ?? 0;
                        }

                        $maternityBenefitmGSSum = $collectedData['maternityBenefitmGSSum'][$month] ?? 0;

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

                foreach ($collectedData['attendanceData'] as $month => $monthData) {
                    foreach ($monthData as $day => $attendance) {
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

                            $totalMaleAbsencesYear += $attendance['totalMaleAbsences'] ?? 0;
                            $totalFemaleAbsencesYear += $attendance['totalFemaleAbsences'] ?? 0;
                            $total_male_ot += $attendance['total_male_ot'] ?? 0;
                            $total_female_ot += $attendance['total_female_ot'] ?? 0;
                        }
                    }
                }

                // Assign data
                $finalDeductions = $collectedData['finalDeductions'];
                $contractorLabourData = $collectedData['contractorLabourData'];
                $finalSuspendedandCompensationData = $collectedData['finalSuspendedandCompensationData'];
                $payrollDataonlyforearned = $collectedData['payrollDataonlyforearned'];
                $womenworkers160daysAfter = $collectedData['womenworkers160daysAfter'];
                $dischargedDismissedWomenWorkersCount = $collectedData['dischargedDismissedWomenWorkersCount'];
                $AdditionalLeaveANDMaternitybenefitpaid = $collectedData['AdditionalLeaveANDMaternitybenefitpaid'];
                $Establishmentdetails = $collectedData['Establishmentdetails'];

                $data = [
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

                // FIXED LINE: Correct way to load view
                $pdfContent = PDF::loadView($pdfViewName, $data)
                    ->setPaper('a4', 'landscape')
                    ->output();

                // S3 Path
                $fileName = "{$prefix}FormU.pdf";
                $s3Path = "State_{$stateId}/Company_{$companyId}/Entity_{$entityId}/Branch_{$branchId}/month_{$month}/year_{$year}/{$fileName}";

                Storage::disk('public')->put($s3Path, $pdfContent);
                return [
                    'path' => $s3Path,
                    'form_name' => $stwa->html_form_name,
                ];
            }





}
