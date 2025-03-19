<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\ContentRegister;
use App\Models\State;
use App\Models\AttendanceRegister;
use App\Models\PayRegister;
use App\Models\CompanyModel;
use App\Models\City;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Add this import
use Illuminate\Support\Facades\Storage;
use App\Exports\MismatchedEmployeeExport;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\SamplePayRegEmployeeExport;

class PayRegisterController extends Controller
{
    //

    protected $CompanyHierarchyController;
    protected $GeographicEntityController;

    // Single constructor that injects both controllers
    public function __construct(GeographicEntityController $GeographicEntityController, CompanyHierarchyController $CompanyHierarchyController)
    {
        // Initialize both controllers
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }


    
    public function showPayRegForm(Request $request)
    {
        $data['modelPopFiles'] = [
            'PayRegister.pay_register_UploadFile_pop_up',
            'PayRegister.pay_register_View_All_pop_up',
        ];
    
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
    
        // Query to filter employees based on the selected payroll month and branch_entity_id
        $query = DB::table('pay_register as pg')
            ->join('emp_company_table as ec', 'pg.employee_id', '=', 'ec.emp_comapny_job_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->join('company_entity as ce', 'eb.company_entity_id', '=', 'ce.company_entity_id')
            ->join('company as c', 'ce.company_id', '=', 'c.company_id')
            ->join('states', 'eb.branch_state_id', '=', 'states.id')
            ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->join('employee_personal_details as epd', 'ej.employee_personal_id', '=', 'epd.emp_per_id')
            ->where('pg.is_active', 1)
            ->select(
                'pg.pay_reg_id',
                'pg.emp_details',
                'pg.monthly_start_date',
                'pg.monthly_end_date',
                'ec.employee_id',
                'eb.branch_entity_id',
                'c.company_name',   // Added Company Name
                'ce.entity_name',   // Added Entity Name
                'eb.branch_name',   // Added Branch Name
                DB::raw("CONCAT(
                    IFNULL(epd.first_name, ''), ' ',
                    IFNULL(epd.middle_name, ''), ' ',
                    IFNULL(epd.last_name, '')
                ) as full_name")
            );
    
        // Apply filters if provided in the request
        if ($request->filled('month')) {
            $query->whereRaw("DATE_FORMAT(pg.monthly_start_date, '%Y-%m') = ?", [$request->month]);
        }
    
        if ($request->filled('branch_entity_id')) {
            $query->where('eb.branch_entity_id', $request->branch_entity_id);
        }
    
        // Get the filtered employee records
        $data['employees'] = $query->get();
    
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['statesandcitiesandzones'] = $this->GeographicEntityController->geographicEntities();
    
        $data['page'] = "PayRegister.pay_register_list";
        return view('admin-main-view')->with($data);
    }
    

// public function edit(Request $request)
// {
//     $id = $request->query('pay_reg_id'); // Retrieve pay_reg_id from query string

//     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

//     $query = PayRegister::where('pay_reg_id', $id)->first();

//     if ($query) {
//         $data['payRegister'] = $query;
//         $data['salaryDetails'] = json_decode($query->emp_details, true) ?? [];
//         $data['edit'] = true;

//         // Format `monthly_start_date` to 'YYYY-MM' for <input type="month">
//         $data['payRegister']->monthly_start_date = date('Y-m', strtotime($query->monthly_start_date));


//         $data['employees'] = DB::table('emp_company_table')
//             ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
//             ->where('emp_company_table.is_active', 1)
//             ->select(
//                 'emp_company_table.*',
//                 'emp_company_table.emp_comapny_job_id',
//                 'emp_company_table.employee_id',
//                 'employee_personal_details.first_name',
//                 'employee_personal_details.middle_name',
//                 'employee_personal_details.last_name'
//             )
//             ->get();
//     } else {
//         $data['payRegister'] = null;
//         $data['salaryDetails'] = [];
//         $data['edit'] = false;
//     }

//     $data['page'] = "PayRegister.pay_register_edit";
//     return view('admin-main-view')->with($data);
// }
// public function edit(Request $request)
// {
//     $id = $request->query('pay_reg_id'); // Retrieve pay_reg_id from query string

//     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

//     $query = PayRegister::where('pay_reg_id', $id)
//         ->join('emp_company_table', 'pay_register.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
//         ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
//         ->select(
//             'pay_register.*',
//             'emp_company_table.*',
//            'emp_company_table.emp_comapny_job_id',
//         )
//         ->first();

//     if ($query) {
//         $data['payRegister'] = $query;
//         $data['salaryDetails'] = json_decode($query->emp_details, true) ?? [];
//         $data['edit'] = true;

//         // Format `monthly_start_date` to 'YYYY-MM' for <input type="month">
//         $data['payRegister']->monthly_start_date = date('Y-m', strtotime($query->monthly_start_date));

//         // $data['employees'] = DB::table('emp_company_table')
//         //     ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
//         //     ->where('emp_company_table.is_active', 1)
//         //     ->select(
//         //         'emp_company_table.*',
//         //         'emp_company_table.emp_comapny_job_id',
//         //         'emp_company_table.employee_id',
//         //         'employee_personal_details.first_name',
//         //         'employee_personal_details.middle_name',
//         //         'employee_personal_details.last_name'
//         //     )
//         //     ->get();
//         //     dd(  $data['employees'] );
//     } else {
//         $data['payRegister'] = null;
//         $data['salaryDetails'] = [];
//         $data['edit'] = false;
//     }

//     $data['page'] = "PayRegister.pay_register_edit";
//     return view('admin-main-view')->with($data);
// }
public function edit(Request $request)
{
    $id = $request->query('pay_reg_id'); // Retrieve pay_reg_id from query string

    $query = PayRegister::where('pay_register.pay_reg_id', $id)
        ->join('emp_company_table', 'pay_register.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
        ->select(
            'pay_register.*',
            'emp_company_table.*',
            'emp_company_table.employee_id',
        )
        ->first();

    if ($query) {
        $data['payRegister'] = $query;
        $data['salaryDetails'] = json_decode($query->emp_details, true) ?? [];
        $data['edit'] = true;

        // Format `monthly_start_date` to 'YYYY-MM' for <input type="month">
        $data['payRegister']->monthly_start_date = date('Y-m', strtotime($query->monthly_start_date));
    } else {
        $data['payRegister'] = null;
        $data['salaryDetails'] = [];
        $data['edit'] = false;
    }

    $data['page'] = "PayRegister.pay_register_edit";
    return view('admin-main-view')->with($data);
}

// public function update(Request $request)
// {
//     $id = $request->query('pay_reg_id'); // Retrieve pay_reg_id from query string

//     $validated = $request->validate([
//         'emp_details' => 'nullable|array',
//         'emp_details.BASIC' => 'nullable|string',
//         'emp_details.DA_VDA' => 'nullable|string',
//         'emp_details.H_R_A' => 'nullable|string',
//         'emp_details.CONV.' => 'nullable|string',
//         'emp_details.H_R_A_ARREARS' => 'nullable|string',
//         'emp_details.MED_ALLOW' => 'nullable|string',
//         'emp_details.ATTENDANCE_BONUS' => 'nullable|string',
//         'emp_details.SPL_ALL' => 'nullable|string',
//         'emp_details.OT' => 'nullable|string',
//         'emp_details.NFT' => 'nullable|string',
//         'emp_details.MATERNITY_BENEFIT' => 'nullable|string',
//         'emp_details.OTHERS' => 'nullable|string',
//         'emp_details.SUSBSITENCE_ALLOWANCE_IF_ANY' => 'nullable|string',
//         'emp_details.EARNED_WAGES_TOTAL' => 'nullable|string',
//         'emp_details.ESI' => 'nullable|string',
//         'emp_details.PF' => 'nullable|string',
//         'emp_details.PT' => 'nullable|string',
//         'emp_details.TDS' => 'nullable|string',
//         'emp_details.SOCIETY' => 'nullable|string',
//         'emp_details.INSURANCE' => 'nullable|string',
//         'emp_details.SAL_ADV' => 'nullable|string',
//         'emp_details.FINES' => 'nullable|string',
//         'emp_details.DAMAGES_LOSS' => 'nullable|string',
//         'emp_details.OTHER_DEDUCTION' => 'nullable|string',
//         'emp_details.DEDUCTIONS_TOTAL' => 'nullable|string',
//         'emp_details.NET_PAYABLE' => 'nullable|string',
//         'emp_details.MODE_OF_PAYMENT_CASH_CHEQUE_NO' => 'nullable|string',
//         'emp_details.UNPAID_LWF' => 'nullable|string',
//         'emp_details.EARNED_CASHLESS_FORWARD' => 'nullable|string',
//         'emp_details.DATE_OF_PAYMENT' => 'nullable|date',
//         'emp_details.REMARKS' => 'nullable|string',
//     ]);

//     $employee = PayRegister::findOrFail($id);

//     $validated['emp_details'] = json_encode($validated['emp_details']);

//     $employee->update($validated);

//     return redirect()->route('salary.showPayRegForm')
//         ->with('success', 'Salary details updated successfully!');
// }
// public function update(Request $request)
// {
//     $id = $request->query('pay_reg_id'); // Retrieve pay_reg_id from query string

//     $validated = $request->validate([
//         'emp_details' => 'nullable|array',
//         'emp_details.BASIC' => 'nullable|string',
//         'emp_details.DA_VDA' => 'nullable|string',
//         'emp_details.H_R_A' => 'nullable|string',
//         'emp_details.CONV.' => 'nullable|string',
//         'emp_details.MED_ALLOW' => 'nullable|string',
//         'emp_details.ATTENDANCE_BONUS' => 'nullable|string',
//         'emp_details.SPL_ALL' => 'nullable|string',
//         'emp_details.OT' => 'nullable|string',
//         'emp_details.NFT' => 'nullable|string',
//         'emp_details.MATERNITY_BENEFIT' => 'nullable|string',
//         'emp_details.OTHERS' => 'nullable|string',
//         'emp_details.SUSBSITENCE_ALLOWANCE_IF_ANY' => 'nullable|string',
//         'emp_details.EARNED_WAGES_TOTAL' => 'nullable|string',
//         'emp_details.ESI' => 'nullable|string',
//         'emp_details.PF' => 'nullable|string',
//         'emp_details.PT' => 'nullable|string',
//         'emp_details.TDS' => 'nullable|string',
//         'emp_details.SOCIETY' => 'nullable|string',
//         'emp_details.INSURANCE' => 'nullable|string',
//         'emp_details.SAL_ADV' => 'nullable|string',
//         'emp_details.FINES' => 'nullable|string',
//         'emp_details.DAMAGES_LOSS' => 'nullable|string',
//         'emp_details.OTHER_DEDUCTION' => 'nullable|string',
//         'emp_details.DEDUCTIONS_TOTAL' => 'nullable|string',
//         'emp_details.NET_PAYABLE' => 'nullable|string',
//         'emp_details.MODE_OF_PAYMENT_CASH_CHEQUE_NO' => 'nullable|string',
//         'emp_details.UNPAID_LWF' => 'nullable|string',
//         'emp_details.EARNED_CASHLESS_FORWARD' => 'nullable|string',
//         'emp_details.DATE_OF_PAYMENT' => 'nullable|date',
//         'emp_details.REMARKS' => 'nullable|string',
//     ]);

//     // Extract numeric values for calculations
//     $earnedWagesTotal = (float) $request->input('emp_details.EARNED_WAGES_TOTAL', 0);
//     $deductionsTotal = (float) $request->input('emp_details.DEDUCTIONS_TOTAL', 0);
//     $netPayable = (float) $request->input('emp_details.NET_PAYABLE', 0);

//     // Check if Earned Wages - Deductions = Net Payable
//     if ($earnedWagesTotal - $deductionsTotal !== $netPayable) {
//         return back()
//             ->withInput() // Retain previous values
//             ->with('error', 'Error: The Net Payable amount does not match the calculated value. Please correct and try again.');
//     }

//     // Proceed with update if calculation is correct
//     $employee = PayRegister::findOrFail($id);
//     $validated['emp_details'] = json_encode($validated['emp_details']);
//     $employee->update($validated);

//     return redirect()->route('salary.showPayRegForm')
//         ->with('success', 'Salary details updated successfully!');
// }
public function update(Request $request)
{
    $id = $request->query('pay_reg_id'); // Retrieve pay_reg_id from query string

    $validated = $request->validate([
        'emp_details' => 'nullable|array',
    ]);

    // Convert all relevant fields to numeric values (treat "Nil", "Nill", "0", and missing fields as zero)
    $fieldsToConvert = [
        'BASIC', 'DA_VDA', 'H_R_A', 'CONV.', 'H_R_A_ARREARS', 'MED_ALLOW',
        'ATTENDANCE_BONUS', 'SPL_ALL', 'OT', 'NFT', 'MATERNITY_BENEFIT', 'OTHERS',
        'SUSBSITENCE_ALLOWANCE_IF_ANY', 'EARNED_WAGES_TOTAL', 'ESI', 'PF', 'PT',
        'TDS', 'SOCIETY', 'INSURANCE', 'SAL_ADV', 'FINES', 'DAMAGES_LOSS',
        'OTHER_DEDUCTION', 'DEDUCTIONS_TOTAL', 'NET_PAYABLE'
    ];

    foreach ($fieldsToConvert as $field) {
        $value = $request->input("emp_details.$field");

        // Treat "Nil", "Nill", empty, or missing fields as zero
        $validated['emp_details'][$field] = is_numeric($value) && $value !== '0'
            ? (float)$value
            : 0;
    }

    // Calculate totals
    $earningsTotal =
        $validated['emp_details']['BASIC'] +
        $validated['emp_details']['DA_VDA'] +
        $validated['emp_details']['H_R_A'] +
        $validated['emp_details']['CONV.'] +
        $validated['emp_details']['H_R_A_ARREARS'] +
        $validated['emp_details']['MED_ALLOW'] +
        $validated['emp_details']['ATTENDANCE_BONUS'] +
        $validated['emp_details']['SPL_ALL'] +
        $validated['emp_details']['OT'] +
        $validated['emp_details']['NFT'] +
        $validated['emp_details']['MATERNITY_BENEFIT'] +
        $validated['emp_details']['OTHERS'] +
        $validated['emp_details']['SUSBSITENCE_ALLOWANCE_IF_ANY'];

    $deductionsTotal =
        $validated['emp_details']['ESI'] +
        $validated['emp_details']['PF'] +
        $validated['emp_details']['PT'] +
        $validated['emp_details']['TDS'] +
        $validated['emp_details']['SOCIETY'] +
        $validated['emp_details']['INSURANCE'] +
        $validated['emp_details']['SAL_ADV'] +
        $validated['emp_details']['FINES'] +
        $validated['emp_details']['DAMAGES_LOSS'] +
        $validated['emp_details']['OTHER_DEDUCTION'];

    $earnedWagesTotal = $validated['emp_details']['EARNED_WAGES_TOTAL'];
    $deductionsTotalDB = $validated['emp_details']['DEDUCTIONS_TOTAL'];
    $netPayable = $validated['emp_details']['NET_PAYABLE'];

    // Enhanced Error Messages
    if ($earningsTotal !== $earnedWagesTotal) {
        return back()
            ->withInput()
            ->with('error', "Error: EARNED_WAGES_TOTAL should be ₹{$earningsTotal}, but found ₹{$earnedWagesTotal}.");
    }

    if ($deductionsTotal !== $deductionsTotalDB) {
        return back()
            ->withInput()
            ->with('error', "Error: DEDUCTIONS_TOTAL should be ₹{$deductionsTotal}, but found ₹{$deductionsTotalDB}.");
    }

    if ($earnedWagesTotal - $deductionsTotal !== $netPayable) {
        return back()
            ->withInput()
            ->with('error', "Error: NET_PAYABLE should be ₹" . ($earnedWagesTotal - $deductionsTotal) . ", but found ₹{$netPayable}.");
    }

    // Proceed with update if all checks pass
    $employee = PayRegister::findOrFail($id);
    $validated['emp_details'] = json_encode($validated['emp_details']);
    $employee->update($validated);

    return redirect()->route('salary.showPayRegForm')
        ->with('success', 'Salary details updated successfully!');
}


    public function showmonthlyPayRegForm(Request $request)
    {
        // Specify files for modal pop-ups
        $data['modelPopFiles'] = [
            'PayRegister.pay_register_UploadFile_pop_up',
            'PayRegister.pay_register_View_All_pop_up',
        ];

        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $query = DB::table('pay_register as pg')
        ->join('company_branch as eb', 'pg.branch_entity_id', '=', 'eb.branch_entity_id') 
        ->join('company_entity as ce', 'eb.company_entity_id', '=', 'ce.company_entity_id') 
        ->join('company as c', 'ce.company_id', '=', 'c.company_id') 
        ->where('pg.is_active', 1)
        ->select(
            DB::raw("DATE_FORMAT(pg.monthly_start_date, '%Y-%m') as pay_month"), 
            'eb.branch_entity_id',
            'eb.branch_name',
            'pg.monthly_start_date',
            'c.company_name',  
            'ce.entity_name',
            DB::raw("COUNT(DISTINCT pg.pay_reg_id) as total_pay_records")
        )
        ->groupBy(
            'pay_month', // Ensure each payroll month is separately grouped
            'eb.branch_entity_id',
            'eb.branch_name',
            'c.company_name',
            'ce.entity_name'
        )
        ->orderBy('pay_month', 'asc')
        ->orderBy('eb.branch_name', 'asc');
    
    // Apply filters if needed
    if ($request->filled('state')) {
        $query->where('eb.branch_state_id', $request->get('state'));
    }
    
    if ($request->filled('branch')) {
        $query->where('eb.branch_entity_id', $request->get('branch'));
    }
    
    // Get the filtered records
    $data['pay_registers'] = $query->get();
    // dd( $data['pay_registers']);
    // Fetch additional data
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    $data['statesandcitiesandzones'] = $this->GeographicEntityController->geographicEntities();
    
    $data['page'] = "PayRegister.monthly_pay_register_list";
    return view('admin-main-view')->with($data);
    
        }

    public function storeHolidays(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'state_id' => 'required|exists:states,id', // Ensure the state exists in the database
            'holiday_name' => 'required|string|max:255',
            'holiday_type' => 'required|string|max:50',
            'date' => 'required|date|', // Ensure date is unique per state
        ]);
        try {
            $holidayId = $request->holiday_id;

            if ($holidayId) {
                // Update an existing holiday record
                $holidayDetail = DB::table('master_holidays')->where('holiday_id', $holidayId)->first();
                if (!$holidayDetail) {
                    return redirect()->back()->with('error', 'Holiday not found.');
                }

                DB::table('master_holidays')
                    ->where('holiday_id', $holidayId)
                    ->update($validatedData);
                return redirect()->back()->with('success', 'Holiday Updated saved successfully.');

            } else {
                // Insert a new holiday record
                DB::table('master_holidays')->insert([
                    'state_id' => $request->input('state_id'),
                    'holiday_name' => $request->input('holiday_name'),
                    'holiday_type' => $request->input('holiday_type'),
                    'date' => $request->input('date'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return redirect()->back()->with('success', 'Holiday information saved successfully.');

            }

        } catch (\Exception $e) {
            // Log error and return user-friendly message
            Log::error('Error saving holiday information: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to save holiday information: ' . $e->getMessage());
        }
    }




    public function uploadFile(Request $request)
    {
        // Validate the request inputs
        $request->validate(['file' => 'required|mimes:csv,xlsx,xls|max:2048', 'companySelect' => 'required', 'entitySelect' => 'required', 'branchSelect' => 'required', 'date_range' => 'required']); 
        [$companyId, $entityId, $branchId, $dateRange] = [$request->input('companySelect'), $request->input('entitySelect'), $request->input('branchSelect'), $request->input('date_range')];
    
        // Ensure the date range is valid
        if (empty($dateRange) || count($dateParts = explode(' - ', str_replace(' to ', ' - ', $dateRange))) !== 2) return back()->with('error', 'Invalid or empty date range. Please use the format "dd-mm-yyyy - dd-mm-yyyy".');
    
        // Extract start and end dates
        [$starting_date, $ending_date] = array_map('trim', $dateParts);
    
        try {
            // Convert date format to Y-m-d for database comparison
            [$startDateCycle, $endDateCycle] = array_map(fn($date) => Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d'), [$starting_date, $ending_date]);
        } catch (\Exception $e) {
            return back()->with('error', 'Invalid date format. Please ensure the dates are in "dd-mm-yyyy" format.');
        }
    
        // Check if attendance register exists for the given date range
        if (!AttendanceRegister::where('monthly_start_date', $startDateCycle)->where('monthly_end_date', $endDateCycle)->where('branch_entity_id', $branchId)->where('is_active', 1)->exists()) 
            return back()->with('error', "Pay Register could not be uploaded for {$startDateCycle} to {$endDateCycle} as Attendance Register not available.");
    
        // Check if a file is selected
        if (!$request->hasFile('file')) return back()->with('error', 'No file selected.');
    
        // Store the uploaded file
        $file = $request->file('file');
        $fullPath = storage_path('app/public/' . ($filePath = $file->storeAs('uploads/PayRegister/', $file->getClientOriginalName(), 'public')));
    
        // Load the file and ensure it has at least a header and one data row
        if (count(($sheet = Excel::toArray([], $fullPath)[0] ?? [])) < 2) 
            return back()->with('error', 'The file must contain a header row and at least one data row.');
    
        // Extract headers from the first row
        $headers = array_map('trim', $sheet[0]);
    
        // Fetch the sample format details from the database
        $contentRegister = ContentRegister::where('page_name', 'pay-register')->where('is_active', '1')->select('header_details')->first(); 
    
        // Check if the sample format exists
        if (!$contentRegister) return back()->with('error', 'Sample Format Data Not There'); 
    
        // Validate header format by comparing with stored header details
        if ($mismatchedColumns = array_diff($headers, array_keys(json_decode($contentRegister->header_details, true)[0] ?? []))) 
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));
    
        // Ensure the "BRANCH_CODE" column exists in the file
        if (($branchPrefixColumnIndex = array_search('BRANCH_CODE', $headers)) === false) return back()->with('error', 'Branch Prefix column not found in Excel file.');
    
        // Validate the branch prefix value
        if (empty($branchPrefixExcel = trim($sheet[1][$branchPrefixColumnIndex] ?? ''))) return back()->with('error', 'Branch Prefix value is missing in Excel file.'); 
    
        // Verify that the branch prefix in the Excel file matches the selected branch
        if (!in_array($branchPrefixExcel, DB::table('company_branch')->where('branch_entity_id', $request->branchSelect)->pluck('branch_prefix')->toArray())) 
            return back()->with('error', 'Branch Code in Excel (' . $branchPrefixExcel . ') does not match for Selected Branch.');
    
        // Fetch employee details based on branch
        $employees = $this->getEmployees($request->branchSelect, $branchPrefixExcel);
    
            
            // Initialize arrays for comparison results
        $comparisonResults = [];
        $notFoundEmployees = $duplicateEmployeeIds = $processedEmployeeIds = [];
            
        // Format the data by mapping headers to values
        $formattedData = array_map(fn($row) => array_combine($headers, $row), array_slice($sheet, 1));
        $allBranchEmployees = $employees->keys()->toArray(); // Get all employee IDs from the database
        $uploadedEmployeeIds = array_column($formattedData, 'E_CODE'); // Get employee IDs from the uploaded file

        // Identify missing employees (exist in the database but not in the file)
        $missingEmployees = array_diff($allBranchEmployees, $uploadedEmployeeIds);

        // Store missing employees in comparison results
        foreach ($missingEmployees as $missingEmployeeId) { $comparisonResults[] = ['E_CODE' => $missingEmployeeId,'status' => 'MissingEmployee'  ]; }

        // Process each row to check employee existence and duplicates
        foreach ($formattedData as $row) {
            $employeeId = $row['E_CODE'] ?? null;
            $status = 'EmployeeNotFound';

            if ($employeeId) {
                if (isset($processedEmployeeIds[$employeeId])) {
                    $duplicateEmployeeIds[] = $employeeId;
                    $status = 'DuplicateEmployeeFound';
                } else {
                    $processedEmployeeIds[$employeeId] = true;
                    if (isset($employees[$employeeId])) {
                        $row['emp_company_job_id'] = $employees[$employeeId]->emp_comapny_job_id;
                        $status = 'EmployeeFound';
                    } else {
                        $notFoundEmployees[] = $employeeId;
                    }
                }
            }

            $comparisonResults[] = array_merge($row, ['status' => $status]);
        }
        // Filter results to only include matched employees
        $matchedResults = array_filter($comparisonResults, fn($result) => $result['status'] === 'EmployeeFound');
        // Get branch entity ID from the first employee record
        $branchEntityId = $employees->first()->company_branch_id ?? null;
        $branch_name_value = $employees->first()->branch_name ?? null;

        // Validate if pay register already exists for the given dates
        if ($starting_date && $ending_date && $branchEntityId) {
            $existingPayRegister = PayRegister::where('branch_entity_id', $branchEntityId)->where('is_active', 1)->select('monthly_start_date', 'monthly_end_date')->first();
            if ($existingPayRegister) { 
                $start = $existingPayRegister->monthly_start_date; 
                $end = $existingPayRegister->monthly_end_date; 
            }
    
            // Prevent duplicate uploads for the same month
            if ($existingPayRegister && $starting_date == $start && $ending_date == $end) 
                return back()->with('error', "The Pay Register already exists for {$start} to {$end}. You cannot upload again for the same month in Branch: {$branch_name_value}.");
    
            // Prevent overlapping date ranges
            if ($existingPayRegister && (($starting_date >= $start && $starting_date <= $end) || ($ending_date >= $start && $ending_date <= $end) || ($starting_date <= $start && $ending_date >= $end))) 
                return back()->with('error', "The Pay Register dates fall within {$start} to {$end}, which is an already uploaded month. You cannot proceed for this month in Branch: {$branch_name_value}.");
    
            // Insert matched employee records into the Pay Register
            $created = array_map(fn($r, $key) => PayRegister::create([
                'employee_id' => $comparisonResults[$key]['emp_company_job_id'] ?? null,
                'emp_details' => json_encode(array_diff_key($r, array_flip(['status', 'E_CODE', 'NAME_OF_THE_EMPLOYEE', 'emp_company_job_id']))),
                'monthly_start_date' => $starting_date ?? null,
                'monthly_end_date' => $ending_date ?? null,
                'branch_entity_id' => $branchEntityId ?? null
            ]), $matchedResults, array_keys($matchedResults));
    
            if (!$created) return back()->with('error', 'Data not uploaded.');
    
                    // Filter results to identify issues like duplicates or missing employees
            $filteredResults = array_filter($comparisonResults, fn($r) => in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployee']));

            if (!empty($filteredResults)) {
                // Prepare data for export
                $exportData = array_merge(
                    [['S.No', 'E_CODE', 'Status']],
                    array_map(fn($r, $i) => [$i + 1, $r['E_CODE'] ?? 'N/A', $r['status']], array_values($filteredResults), array_keys($filteredResults))
                );

                // Store export data in session
                session()->put('exportData', $exportData);
                return back()->with([
                    'success' => 'Data successfully inserted for matched employees only.',
                    'danger'  => 'But we found some missed, duplicate, and mismatched employees.'
                ]);
            }

            return back()->with('success', 'Data successfully inserted.');
        }                     
    }
    


    private function getEmployees($branchId, $branchPrefix) { 
        return DB::table('emp_company_table as ec')->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')->join('states as sta', 'ewk.working_state', '=', 'sta.id')->join('cityes as city', 'ewk.working_city', '=', 'city.id')->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')->where([['ec.company_branch_id', $branchId], ['cb.branch_prefix', $branchPrefix]])->select('ec.emp_comapny_job_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name', 'ed.department_name', 'sta.state_name', 'city.city_name')->get()->keyBy('employee_id'); 
    }

    
    public function deactivateHoliday($holiday_id)
    {
        try {
            // Find the holiday by its ID, or throw a ModelNotFoundException if not found
            $holiday = HolidayModel::findOrFail($holiday_id);

            // Check if the holiday is already inactive
            if ($holiday->is_active == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'The holiday is already inactive.'
                ], 400);
            }

            // Mark the holiday as inactive (set is_active to 0)
            $holiday->is_active = 0;
            $holiday->save();

            // Respond with a success message
            return response()->json([
                'success' => true,
                'message' => 'The holiday has been marked as inactive successfully.'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle the case where the holiday is not found
            return response()->json([
                'success' => false,
                'message' => 'Holiday not found.'
            ], 404);
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle any database-related exceptions
            return response()->json([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            // Handle any other unexpected exceptions
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getEmployeeDetails($payRegId)
    {
        // Fetch the pay register details
        $payRegister = DB::table('pay_register as pg')
            ->join('emp_company_table as ec', 'pg.employee_id', '=', 'ec.emp_comapny_job_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->where('pg.pay_reg_id', $payRegId)
            ->where('pg.is_active', 1)
            ->select(
                'pg.pay_reg_id',
                'pg.emp_details',
                'ec.employee_id',
                'eb.branch_name'
            )
            ->first();

        // Check if data was found and return the result
        if ($payRegister) {
            return response()->json($payRegister); // Return the full result
        } else {
            return response()->json(['error' => 'Employee details not found.'], 404);
        }
    }



    public function downloadSamplePayreg()
    {
        return Excel::download(new SamplePayRegEmployeeExport, 'sample_payReg_format.xlsx');
    }


}
