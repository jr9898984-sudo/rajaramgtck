<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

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
        $employees = DB::table('emp_company_table as ec')
        ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
        ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
        ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
        ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
        ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
        ->join('department as ed', 'ed.department_id', '=', 'ej.department')
        ->join('designation as des', 'des.designation_id', '=', 'ej.designation')
        ->where('cb.branch_state_id',31)
        ->selectRaw("DATE_FORMAT(ej.entity_date_of_joining, '%Y-%m') as month, 
                 COUNT(ec.employee_id) as employee_count, 
                 ec.employee_id,
                 cb.branch_entity_id, 
                 cb.branch_name,cb.branch_prefix"
                 )
        ->groupBy('month', 'cb.branch_entity_id')
        ->orderBy('month', 'asc')
        ->get();
    
        // Prepare data to pass to the view
        $data = [
            'detailsData' => $employees,
            'companies' => $companies,
            'page' => "workmenForm1.workmen_pdf_generation",
        ];
    
        // Return view with data
        return view('admin-main-view')->with($data);
    }
    
    
    public function workmenData($branchSelect, $monthYear) {
        // If no date is provided, use the current month and year
        $currentMonthYear = $monthYear 
                            ? Carbon::createFromFormat('Y-m', $monthYear)->format('Y-m')
                            : now()->format('Y-m'); // Get current year-month

        return DB::table('emp_company_table as ec')
            ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->join('company as com', 'com.company_id', '=', 'ec.company_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
            ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
            ->where('ec.company_branch_id', $branchSelect)
            ->whereRaw("DATE_FORMAT(ej.entity_date_of_joining, '%Y-%m') = ?", [$currentMonthYear]) // Filter by month
            ->select(
                'ec.employee_id',
                'cb.branch_name',
                'cb.branch_prefix',
                'com.company_name',
                'sta.state_name',
                'cb.branch_address',
                'cb.location_code',
                'ej.entity_date_of_joining',
                'sta.id'
            )
            ->orderBy('ej.entity_date_of_joining', 'asc')
            ->get();
    
    }
    
    
     
    public function generateWorkmen($name, $branchId, $month)
    {   
        // Fetch data based on form name
        if ($name === 'workmenForm') {
            $detailsData = $this->workmenData($branchId, $month);
    
            // Check if $detailsData is null or empty BEFORE converting to an array
            if (is_null($detailsData) || $detailsData->isEmpty()) {
                return back()->withErrors(['error' => 'No records found for the given date range.']);
            }
    
            // Access first element and check attributes
            $data = $detailsData->first();
            if (isset($data->id) && $data->id == 31) {
                $name = "TNPdfForms.tn_workmen_pdf_form"; 
            }
        } else {
            return back()->withErrors(['error' => 'Invalid form name specified.']);
        }
    
        // Now convert it to an array after all checks
        $detailsDatas = $detailsData->toArray();
    
        // Prepare the data for the PDF view
        $data = [
            'details' => $detailsDatas,
            'page' => $name,
            'is_pdf' => true,
        ];
    
        // Generate the PDF using DomPDF
        $pdf = PDF::loadView($data['page'], $data)->setPaper('a2', 'landscape');
    
        // Return the PDF as a stream
        return $pdf->stream('pdf-generation.pdf');
    }
    
    
}
