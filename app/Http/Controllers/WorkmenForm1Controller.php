<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\StateWiseAllForms; 

class WorkmenForm1Controller extends Controller
{
    protected $CompanyHierarchyController;
    protected $GeographicEntityController;

    public function __construct(
         GeographicEntityController $GeographicEntityController,
         CompanyHierarchyController $CompanyHierarchyController,
         S3FileUploadController $S3FileUploadController,
    ) {
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;

    }
   public function workmenRegisterData(Request $request)
{
    // Fetch company hierarchy data
    $companies = $this->CompanyHierarchyController->getCompanyHierarchy();
    $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();      

    // Retrieve inputs from the request
    $companySelect = $request->input('company');
    $entitySelect  = $request->input('entity');
    $branchSelect  = $request->input('branch');
    $monthYear     = $request->input('month');
    
    // Initialize default current month and year
    $currentMonth = now()->month;
    $currentYear  = now()->year;
    
    if ($monthYear) {
        // Parse monthYear into month and year
        $parsedDate   = Carbon::createFromFormat('Y-m', $monthYear);
        $currentMonth = $parsedDate->month;
        $currentYear  = $parsedDate->year;
    }

    $currentMonthYear = now()->format('Y-m'); // Current Year-Month
    
    // Main Query to get branch + month-wise records
    $query = DB::table('company_branch as cb')
        ->leftJoin('emp_company_table as ec', 'cb.branch_entity_id', '=', 'ec.company_branch_id')
        ->leftJoin('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
        ->leftJoin('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
        ->leftJoin('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
        ->join('company', 'company.company_id', '=', 'cb.company_id')
        ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
        ->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')
        ->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')
        
        ->whereRaw("DATE_FORMAT(cb.commencement_date, '%Y-%m') <= ?", [$currentMonthYear])
        ->selectRaw("
            sta.state_name, 
            company.company_name,
            sta.id as state_id,
            DATE_FORMAT(cb.commencement_date + INTERVAL (months_sequence.n) MONTH, '%Y-%m') as month,
            cb.branch_entity_id, 
            cb.branch_name, 
            cb.branch_prefix
        ")
        ->crossJoin(DB::raw("(SELECT 0 as n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 
                            UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 
                            UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9 
                            UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12 
                            UNION ALL SELECT 13 UNION ALL SELECT 14 UNION ALL SELECT 15 
                            UNION ALL SELECT 16 UNION ALL SELECT 17 UNION ALL SELECT 18 
                            UNION ALL SELECT 19 UNION ALL SELECT 20) as months_sequence"))
        ->whereRaw("DATE_FORMAT(cb.commencement_date + INTERVAL (months_sequence.n) MONTH, '%Y-%m') <= ?", [$currentMonthYear])
        ->groupBy('month', 'cb.branch_entity_id')
        ->orderBy('month', 'asc');

    if ($branchSelect) {
        $query->where('cb.branch_entity_id', $branchSelect);
    }

    // **Get Results**
    $employees = $query->get();

    // Collect unique state + branch IDs
    $stateIds  = $employees->pluck('state_id')->unique();
    $branchIds = $employees->pluck('branch_entity_id')->unique();

    // Fetch state-wise forms efficiently
    $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
        ->where('form_prefix', 'LIKE', '%WM%')
        ->select('state_id', 'form_prefix', 'form_name')
        ->get()
        ->groupBy('state_id');

        // Fetch pdf_registrations for workmen forms (with fromdate as YYYY-MM-00)
        $pdfRegistrations = DB::table('pdf_registrations')
            ->whereIn('state_id', $stateIds)
            ->whereIn('branch_id', $branchIds)
            ->where('formtype', 'workmen')
            ->where('is_active', 1)
            ->get()
            ->keyBy(function ($item) {
                // Key format => branchId_stateId_YYYY-MM
                return $item->branch_id . '_' . $item->state_id . '_' . substr($item->formdate, 0, 7);
            });

        // Merge data and group by state and branch
        $detailsData = $employees->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms, $pdfRegistrations) {
            $stateForms = $stateWiseForms[$stateId] ?? collect();
            $firstForm  = $stateForms->first(); // Fetch first form for the state

            return [
                'state_id'   => $stateId,
                'state_name' => $branches->first()->state_name,
                'branches'   => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($firstForm, $pdfRegistrations) {
                    return $branchData->map(function ($workmen) use ($firstForm, $pdfRegistrations) {
                        $companyName = $workmen->company_name;
                        $formName    = optional($firstForm)->form_name;
                        $updatedFormName = str_replace('Granary', $companyName, $formName);

                        // Construct key for pdf_registrations
                                                // Construct key for pdf_registrations
                            $pdfKey = $workmen->branch_entity_id . '_' . $workmen->state_id . '_' . $workmen->month;
                            $pdfRow = $pdfRegistrations->get($pdfKey);

                            $allowRegisteredUrl = $pdfRow && is_null($pdfRow->insert_record_date) && is_null($pdfRow->update_record_date);

                            return [
                                'form_prefix'        => optional($firstForm)->form_prefix,
                                'form_name'          => $updatedFormName,
                                'branch_entity_id'   => $workmen->branch_entity_id,
                                'company_name'       => $workmen->company_name,
                                'branch_name'        => $workmen->branch_name,
                                'branch_prefix'      => $workmen->branch_prefix,
                                'state_id'           => $workmen->state_id,
                                'state_name'         => $workmen->state_name,
                                'month'              => $workmen->month,
                                'fromdate'           => $workmen->month . '-00',
                                'registered_url'     => ($allowRegisteredUrl && $pdfRow) 
                                                        ? ltrim(parse_url($pdfRow->registered_url, PHP_URL_PATH), '/') 
                                                        : null,
                            ];

                    })->filter(function ($data) {
                        return !empty($data['form_prefix']);
                    });
                })->filter(function ($branch) {
                    return $branch->isNotEmpty();
                }),
            ];
        })->filter(function ($state) {
            return $state['branches']->isNotEmpty();
        });

        // Prepare data to pass to the view
        $data = [
            'StatesData'  => $StatesData,
            'detailsData' => $detailsData,
            'companies'   => $companies,
            'page'        => "workmenForm1.workmen_pdf_list",
        ];


    return view('admin-main-view')->with($data);
}

   
    public function workmenData($branchSelect, $monthYear,$stateid) {
        $currentMonthYear = $monthYear 
            ? Carbon::createFromFormat('Y-m', $monthYear)->format('Y-m')
            : now()->format('Y-m'); // Get current year-month
        // Fetch employee-related data
        $result = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->join('company as com', 'com.company_id', '=', 'ec.company_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->leftJoin('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
            ->leftJoin('address_details', 'address_details.emp_personal_details_id', '=', 'ec.employee_personal_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
            ->leftJoin('employee_status as es', 'es.employee_id', '=', 'ec.emp_comapny_job_id')
            ->where('ec.company_branch_id', $branchSelect)
            ->where('cb.branch_state_id', $stateid)
            ->where(function ($query) use ($currentMonthYear) {
                $query->whereNull('es.employee_status_date')
                      ->orWhere(DB::raw("DATE_FORMAT(es.employee_status_date, '%Y-%m')"), '>=', $currentMonthYear);
            })
            ->whereBetween(DB::raw("DATE_FORMAT(ej.entity_date_of_joining, '%Y-%m')"), ['1900-01', $currentMonthYear]) 
            ->select(
                DB::raw("CONCAT(
                    IFNULL(ep.first_name, ''), ' ', 
                    IFNULL(ep.middle_name, ''), ' ', 
                    IFNULL(ep.last_name, '')
                ) as fullname"),
                'ec.employee_id',
                'cb.branch_name',
                'cb.branch_prefix',
                'com.company_name',
                'sta.state_name',
                'cb.branch_address',
                'cb.location_code',
                'ej.entity_date_of_joining',
                DB::raw("CASE 
                    WHEN ej.entity_date_of_joining IS NOT NULL 
                        AND DATE_ADD(ej.entity_date_of_joining, INTERVAL 480 DAY) <= NOW()
                    THEN DATE_ADD(ej.entity_date_of_joining, INTERVAL 480 DAY)
                    ELSE NULL 
                END as completion_480_days"),
                'sta.id',
                'designation.designation_name',  
                'address_details.current_address_line1',
                'ej.employment_type',
                'es.employee_status_date'
            )
            ->groupBy('ec.employee_id')
            ->orderBy('ej.entity_date_of_joining', 'asc')
            ->get();
        // If no employees found, return only branch & company details
        if ($result->isEmpty()) {
            $branchDetails = DB::table('company_branch as cb')
                ->join('company as com', 'com.company_id', '=', 'cb.company_id')
                ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
                ->where('cb.branch_entity_id', $branchSelect)
                ->select(
                    'cb.branch_name',
                    'cb.branch_prefix',
                    'com.company_name',
                    'sta.state_name',
                    'cb.branch_address',
                    'cb.location_code',
                    'sta.id'
                )
                ->first();
    
            if ($branchDetails) {
                return collect([
                    (object) array_merge((array) $branchDetails, [
                        'fullname' => 'NIL',
                        'employee_id' => 'NIL',
                        'entity_date_of_joining' => 'NIL',
                        'completion_480_days' => 'NIL',
                        'designation_name' => 'NIL',
                        'current_address_line1' => 'NIL',
                        'employment_type' => 'NIL',
                        'employee_status_date' => 'NIL',
                    ])
                ]);
            }
        }
    
        return $result;
    }
    
    
    
     
    public function generateWorkmen($prefix,$branchId, $month,$stateid)
    {   
        // Fetch data based on form name
        $detailsData = $this->workmenData($branchId, $month,$stateid);
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No form data available for the given parameters.']);
        }

        $data = $detailsData->first(); 

        if (!isset($data->id)) {
            return back()->withErrors(['error' => 'Invalid data received.']);
        }

        // Fetch state-wise forms for the given state ID
        $stwa = StateWiseAllForms::where('state_id', $data->id)
        ->where('form_prefix', $prefix)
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
        $data = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        // Generate PDF using DomPDF
        $pdf = PDF::loadView($pdfViewName, $data)->setPaper('a4', 'landscape');

        // Return PDF as a stream
        return $pdf->stream('pdf-generation.pdf');


                }
                


            public function Processdfgenerateworkmen(Request $request)
            {   
                $branchId  = $request->branch_entity_id;
                $stateId   = $request->state_id;
                $startDate = $request->start_date;

                // Validate input
                if (empty($branchId) || empty($stateId) || empty($startDate)) {
                    return back()->withErrors(['error' => 'Branch, State, and Start Date are required.']);
                }

                $dateObj   = Carbon::parse($startDate);
                $year      = $dateObj->year;
                $month     = $dateObj->format('m');

                // Fetch data for Workmen form
                $detailsData = $this->workmenData($branchId, $startDate, $stateId);

                if ($detailsData->isEmpty()) {
                    return back()->withErrors(['error' => 'No form data available for the given parameters.']);
                }

                // Get the first active Workmen form for this state
                $form = $this->getFirstActiveAttendanceForm($stateId, "WM");
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                // Generate PDF
                $pdfContent = PDF::loadView($pdfViewName, ['details' => $detailsData])
                                ->setPaper('a4', 'landscape')
                                ->output();

                $filename   = "workmen_{$branchId}_{$year}_{$month}.pdf";
                $folderPath = "state_{$stateId}/entity_{$branchId}/workmen/";

                // Upload PDF to S3
                $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                    [
                        'content'       => $pdfContent,
                        'foldername'    => $folderPath,
                        'fileName'      => $filename,
                        'document_type' => 'workmen',
                    ]
                ], 'WorkmenForm', $branchId);

                if (empty($uploadedFiles[0]['url'])) {
                    return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                }

                $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');

                // Insert/Update DB
                $fromDate = "{$year}-{$month}-00";
                $registrationData = [
                    'branch_id'          => $branchId,
                    'formtype'           => 'workmen',
                    'registered_url'     => $pdfPath,
                    'state_id'           => $stateId,
                    'formdate'           => $fromDate,
                    'is_active'          => 1,
                    'updated_at'         => now(),
                    'update_record_date' => null,
                    'insert_record_date' => null,
                ];

                $existingPdf = DB::table('pdf_registrations')
                    ->where('branch_id', $branchId)
                    ->where('formtype', 'workmen')
                    ->whereDate('formdate', $fromDate)
                    ->first();

                if ($existingPdf) {
                    DB::table('pdf_registrations')
                        ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                        ->update($registrationData);
                } else {
                    $registrationData['created_at'] = now();
                    DB::table('pdf_registrations')->insert($registrationData);
                }

                return [
                    'status'  => true,
                    'message' => 'Workmen PDF generated successfully.',
                ];
            }



            
            public function getFirstActiveAttendanceForm($stateId, $shortcode)
            {
                $form = StateWiseAllForms::where([
                        ['state_id', '=', $stateId],
                        ['is_active', '=', 1],
                    ])
                    ->where('form_prefix', 'LIKE', "%__$shortcode")
                    ->first();

                return $form;
            }
    
}
