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
        $currentMonthYear = now()->format('Y-m'); // Current Year-Month

            $query = DB::table('company_branch as cb')
                ->join('emp_company_table as ec', 'cb.branch_entity_id', '=', 'ec.company_branch_id')
                ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
                ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
                ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
                ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
                ->join('department as ed', 'ed.department_id', '=', 'ej.department')
                ->join('designation as des', 'des.designation_id', '=', 'ej.designation')
                ->where('cb.branch_state_id', 31)
                ->whereRaw("DATE_FORMAT(cb.commencement_date, '%Y-%m') <= ?", [$currentMonthYear]) // Only fetch branches that started before or in the current month
                ->selectRaw("
                    sta.state_name,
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
            
                if ($monthYear) {
                    $query->whereRaw('YEAR(commencement_date) = ?', [$currentYear])
                    ->whereRaw('MONTH(commencement_date) = ?', [$currentMonth]);
                }
            
            // **Get Results**
            $employees = $query->get();
                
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
        $currentMonthYear = $monthYear 
            ? Carbon::createFromFormat('Y-m', $monthYear)->format('Y-m')
            : now()->format('Y-m'); // Get current year-month
    
        return DB::table('emp_company_table as ec')
            ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->join('company as com', 'com.company_id', '=', 'ec.company_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
            ->join('address_details', 'address_details.emp_personal_details_id', '=', 'ec.employee_personal_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
            ->leftJoin('employee_status as es', 'es.employee_id', '=', 'ec.emp_comapny_job_id') // Joining emp_status table
            ->where('ec.company_branch_id', $branchSelect)
            ->where('cb.branch_state_id', 31)
            ->where(function ($query) use ($currentMonthYear) {
                $query->whereNull('es.employee_status_date') // Include active employees
                      ->orWhere(DB::raw("DATE_FORMAT(es.employee_status_date, '%Y-%m')"), '>=', $currentMonthYear); // Show terminated employees only up to termination month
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
                'es.employee_status_date' // Include termination date for reference
            )
            ->groupBy('ec.employee_id')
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
