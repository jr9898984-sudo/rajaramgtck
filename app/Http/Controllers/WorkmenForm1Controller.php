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
        CompanyHierarchyController $CompanyHierarchyController
    ) {
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    public function workmenRegisterData(Request $request)
    {
        // Fetch company hierarchy data
        $companies = $this->CompanyHierarchyController->getCompanyHierarchy();
        $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();      
        // Retrieve inputs from the request
        $companySelect = $request->input('company');
        $entitySelect = $request->input('entity');
        $branchSelect = $request->input('branch');
        $monthYear = $request->input('month');
        
        // Initialize default current month and year
        $currentMonth = now()->month;
        $currentYear = now()->year;
        
        if ($monthYear) {
            // Parse monthYear into month and year
            $parsedDate = Carbon::createFromFormat('Y-m', $monthYear);
            $currentMonth = $parsedDate->month;
            $currentYear = $parsedDate->year;
        }
        $currentMonthYear = now()->format('Y-m'); // Current Year-Month
    
        $query = DB::table('company_branch as cb')
            ->leftJoin('emp_company_table as ec', 'cb.branch_entity_id', '=', 'ec.company_branch_id')
            ->leftJoin('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->leftJoin('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'cb.company_id')
            ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
            ->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')
            ->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')
            ->whereRaw("DATE_FORMAT(cb.commencement_date, '%Y-%m') <= ?", [$currentMonthYear]) // Only fetch branches that started before or in the current month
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
                                UNION ALL SELECT 19 UNION ALL SELECT 20) as months_sequence")) // Generates months dynamically
            ->whereRaw("DATE_FORMAT(cb.commencement_date + INTERVAL (months_sequence.n) MONTH, '%Y-%m') <= ?", [$currentMonthYear]) // Ensure we only go up to the current month
            ->groupBy('month', 'cb.branch_entity_id')
            ->orderBy('month', 'asc');
    
        if ($branchSelect) {
            $query->where('cb.branch_entity_id', $branchSelect);
        }
    
        // **Get Results**
        $employees = $query->get();
        
        // Collect unique state IDs from employees data
        $stateIds = $employees->pluck('state_id')->unique();   
        // Fetch state-wise forms efficiently in a single query
        $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
            ->where('form_prefix', 'LIKE', '%WM%')
            ->select('state_id', 'form_prefix', 'form_name')
            ->get()
            ->groupBy('state_id');
    
        // Merge data and group by state and branch
        $detailsData = $employees->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms) {
            $stateForms = $stateWiseForms[$stateId] ?? collect();
            $firstForm = $stateForms->first(); // Fetch first form for the state
    
            return [
                'state_id' => $stateId,
                'state_name' => $branches->first()->state_name,
                'branches' => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($firstForm) {
                    return $branchData->map(function ($workmen) use ($firstForm) {
                        $companyName = $workmen->company_name;
                        $formName = optional($firstForm)->form_name;
                        // Dynamically replace "Granary" with the company name
                        $updatedFormName = str_replace('Granary', $companyName, $formName);
    
                        return [
                            'form_prefix'       => optional($firstForm)->form_prefix,
                            'form_name'         => $updatedFormName, // Updated form name
                            'branch_entity_id'  => $workmen->branch_entity_id,
                            'company_name'      => $workmen->company_name,
                            'branch_name'       => $workmen->branch_name,
                            'branch_prefix'     => $workmen->branch_prefix,
                            'state_id'          => $workmen->state_id,
                            'state_name'        => $workmen->state_name,
                            'month'             => $workmen->month,
                        ];
                    })->filter(function ($data) {
                        return !empty($data['form_prefix']); // Only include items where form_prefix is present
                    });
                })->filter(function ($branch) {
                    return $branch->isNotEmpty(); // Ensure branches with no form_prefix are removed
                }),
            ];
        })->filter(function ($state) {
            return $state['branches']->isNotEmpty(); // Ensure states with no valid branches are removed
        });
    
        // Prepare data to pass to the view
        $data = [
            'StatesData' => $StatesData,
            'detailsData' => $detailsData,
            'companies' => $companies,
            'page' => "workmenForm1.workmen_pdf_list",
        ];
    
        // Return view with data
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
    
    
}
