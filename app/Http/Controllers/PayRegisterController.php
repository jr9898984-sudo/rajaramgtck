<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\ContentRegister;
use App\Models\State;
use App\Models\PayRegister;



use App\Models\City;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Add this import
use Illuminate\Support\Facades\Storage;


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
        // Specify files for modal pop-ups 
        $data['modelPopFiles'] = [
            'PayRegister.pay_register_UploadFile_pop_up',
            'PayRegister.pay_register_View_All_pop_up',

        ];
    
     
        // Fetch employee details related to the pay register
        $employees = DB::table('pay_register as pg')
            ->join('emp_company_table as ec', 'pg.employee_id', '=', 'ec.emp_comapny_job_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->where('pg.is_active', 1)
            ->select(
                'pg.pay_reg_id',
                'pg.emp_details',
                'pg.monthly_start_date',
                'pg.monthly_end_date',
                'ec.employee_id',
                'eb.branch_name'
            )
            ->get();
    
        $data['employees'] = $employees;
    
          // $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
          $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

          $data['statesandcitiesandzones'] = $this->GeographicEntityController->geographicEntities();
  
        // Pass the data to the view
        $data['page'] = "PayRegister.pay_register_list";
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
    // Validate if the file is uploaded
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
        'date_range' => 'required'
    ]);

    [$starting_date, $ending_date] = (count($date_parts = explode(" to ", $request->date_range)) === 2) ? $date_parts : [null, null];

  
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads/PayRegister/', $fileName, 'public');
        $fullPath = storage_path('app/public/uploads/PayRegister/' . $fileName);

        // Load Excel data
        $rows = Excel::toArray([], $fullPath);
        $sheet = $rows[0] ?? []; // Assuming single sheet
   

        
        // Validate sheet content
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }

        // Extract headers
        $headers = array_map('trim', $sheet[0]);

        // Validate against sample file
        $sampleFilePath = 'uploads/PAY_REG_SAMPLE_3.xlsx';
        if (Storage::disk('public')->exists($sampleFilePath)) {
            $sampleData = Excel::toArray([], Storage::disk('public')->path($sampleFilePath));
            $sampleHeaders = array_map('trim', $sampleData[0][0] ?? []);
            if ($headers !== $sampleHeaders) {
                return back()->with('error', 'Invalid header format. Please ensure headers match the sample.');
            }
        } else {
            return back()->with('error', 'Sample file not found.');
        }

        // Format data rows
        $formattedData = [];
        foreach (array_slice($sheet, 1) as $row) {
            $formattedData[] = array_combine($headers, $row);
        }


        // Fetch employee details from the database
        $employees = DB::table('emp_company_table as ec')
        ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
        ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
        ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
        ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
        ->join('states as sta', 'ewk.working_state', '=', 'sta.id')
        ->join('cityes as city', 'ewk.working_city', '=', 'city.id')
        ->join('department as ed', 'ed.department_id', '=', 'ej.department')
        ->join('designation as des', 'des.designation_id', '=', 'ej.designation')
        ->where([
            ['ec.company_id', $request->companySelect],
            ['ec.company_entity_id', $request->entitySelect],
            ['ec.company_branch_id', $request->branchSelect],
        ])
        ->select(
            'ec.emp_comapny_job_id',
            'ec.employee_id',
            'ec.company_branch_id',
            'cb.branch_name',
            'ed.department_name',
            'sta.state_name',
            'city.city_name'
        )
        ->get()
        ->keyBy('employee_id');


        // Compare uploaded data with employee data
        $comparisonResults = [];
        $notFoundEmployees = [];
        foreach ($formattedData as $row) {
            $employeeId = $row['EMPLOYEE_ID'] ?? null;

            $status = 'EmployeeNotFound';

            if ($employeeId && isset($employees[$employeeId])) {
                $employee = $employees[$employeeId];

                $status = 'EmployeeFound'; // Mark as 'EmployeeFound' if found

                // Process JOIN_DATE if it exists
                if (!empty($row['JOIN_DATE'])) {
                    try {
                        $dateSerial = (int)$row['JOIN_DATE'];
                        $formattedDate = Carbon::createFromFormat('Y-m-d', '1900-01-01')
                            ->addDays($dateSerial - 2)
                            ->format('d-m-Y');
                        $row['JOIN_DATE'] = $formattedDate;
                    } catch (\Exception $e) {
                        $row['JOIN_DATE'] = 'Invalid Date';
                    }
                }

                $comparisonResults[] = array_merge($row, [
                    'emp_company_job_id' => $employee->emp_comapny_job_id,

                    'status' => $status // Always add status here
                ]);
            } else {
                $comparisonResults[] = array_merge($row, [
                    'status' => $status // Add status even if employee is not found
                ]);
                $notFoundEmployees[] = $employeeId ?? 'Unknown';
            }
        }

            // Filter matched results
            $matchedResults = array_filter($comparisonResults, fn($result) => $result['status'] !== 'EmployeeNotFound');

            // Handle employee count mismatch
            if (count($matchedResults) !== $employees->count()) {
                return back()->with(
                    'error',
                    'Employee(s) count mismatch. Found ' . $employees->count() .
                    ' employees for the Branch, but matched ' . count($matchedResults) . '.'
                );
            }

            // Handle mismatched employee details
            $mismatchedResults = array_filter($comparisonResults, fn($result) => $result['status'] === 'EmployeeNotFound');

            if (!empty($mismatchedResults)) {
                $notFoundIds = array_map(fn($result) => $result['EMPLOYEE_ID'] ?? 'Unknown', $mismatchedResults);
                return back()->with(
                    'error',
                    count($mismatchedResults) . ' employee(s) details do not match: ' . implode(', ', $notFoundIds)
                );
            }



        $branchEntityId = $employees->first()->company_branch_id ?? null;  // Assuming all employees in the branch have the same branch_entity_id

        $branch_name_value = $employees->first()->branch_name ?? null;  // Assuming all employees in the branch have the same branch_entity_id


        if ($starting_date && $ending_date && $branchEntityId) {

            $checkingOnOneTimeUpload = PayRegister::where('branch_entity_id', $branchEntityId)
            ->where('is_active', '1')
            ->select('monthly_start_date', 'monthly_end_date')
            ->first();
        
                if($checkingOnOneTimeUpload ){
                  $monthly_start_date =  $checkingOnOneTimeUpload->monthly_start_date;
                  $monthly_end_date =  $checkingOnOneTimeUpload->monthly_end_date;
                  if (
                    ($starting_date >= $monthly_start_date && $starting_date <= $monthly_end_date) || 
                    ($ending_date >= $monthly_start_date && $ending_date <= $monthly_end_date)
                ) {
                    // Redirect back with an error message
                    return back()->with('error', "The dates fall within an already uploaded month. You cannot proceed for this month for this Branch:{$branch_name_value}.");
                }


                }
         
            $existingData = PayRegister::where('monthly_start_date', $starting_date)
                ->where('monthly_end_date', $ending_date)
                ->where('branch_entity_id', $branchEntityId)  
                ->where('is_active', '1')
                ->exists();
        
            if ($existingData) {
                return back()->with('error', "Pay Register {$starting_date} TO {$ending_date} for these dates has already been uploaded.");
            }  else {


                $filteredResults = array_map(function ($employee) {
                    $result = [
                        'L_O_P' => $employee['L_O_P'],
                        'TOTAL_WORKED_DAYS' => $employee['TOTAL_WORKED_DAYS'],
                        'BASIC' => $employee['BASIC'],
                        'BASIC_ARREARS' => $employee['BASIC_ARREARS'],
                        'H_R_A' => $employee['H_R_A'],
                        'H_R_A_ARREARS' => $employee['H_R_A_ARREARS'],
                        'SPECIAL_ALLOWANCE' => $employee['SPECIAL_ALLOWANCE'],
                        'SPECIAL_ALLOWANCE_ARREARS' => $employee['SPECIAL_ALLOWANCE_ARREARS'],
                        'VARIABLE_PAY' => $employee['VARIABLE_PAY'],
                        'L_T_A' => $employee['L_T_A'],
                        'L_T_A_ARREARS' => $employee['L_T_A_ARREARS'],
                        'OTHER_EARNINGS' => $employee['OTHER_EARNINGS'],
                        'EX_GRATIA' => $employee['EX_GRATIA'],
                        'GROSS_SALARY' => $employee['GROSS_SALARY'],
                        'LEAVE_ENCASHMENT' => $employee['LEAVE_ENCASHMENT'],
                        'GRATUITY' => $employee['GRATUITY'],
                        'BEAMACS_SAVING_PAYABLE' => $employee['BEAMACS_SAVING_PAYABLE'],
                        'NOTICE_PERIOD_DAYS' => $employee['NOTICE_PERIOD_DAYS'],
                        'NOTICE_PERIOD_PAYABLE' => $employee['NOTICE_PERIOD_PAYABLE'],
                        'ARREAR_GROSS_PAY' => $employee['ARREAR_GROSS_PAY'],
                        'TOTAL_GROSS' => $employee['TOTAL_GROSS'],
                        'EPF' => $employee['EPF'],
                        'EPF_ARREARS' => $employee['EPF_ARREARS'],
                        'ESIC' => $employee['ESIC'],
                        'ESIC_ARREARS' => $employee['ESIC_ARREARS'],
                        'PROF_TAX' => $employee['PROF_TAX'],
                        'INCOME_TAX' => $employee['INCOME_TAX'],
                        'OPS_DEDUCTION' => $employee['OPS_DEDUCTION'],
                        'DEDUCTIONS' => $employee['DEDUCTIONS'],
                        'NET_SALARY' => $employee['NET_SALARY'],
                        'PF_WAGES' => $employee['PF_WAGES'],
                    ];
                
                    // Conditionally add 'LAST_WORKING_DAY' only if it's not null or empty
                    if (!empty($employee['LAST_WORKING_DAY'])) {
                        $result['LAST_WORKING_DAY'] = $employee['LAST_WORKING_DAY'];
                    }
                
                    return $result;
                }, $comparisonResults);
                
                $employeeId = array_map(function ($employees) {
                    return [
                       
                        'emp_company_job_id' => $employees['emp_company_job_id'],
                       
                    ];
                }, $comparisonResults);
                
                // Output the filtered results
                

                    // Output the filtered results
                    foreach ($filteredResults as $key => $result) {
                        PayRegister::create([
                            'employee_id' => $employeeId[$key]['emp_company_job_id'] ?? null,
                            'emp_details' => json_encode($result),
                            'monthly_start_date' => $starting_date ?? null,
                            'monthly_end_date' => $ending_date ?? null,
                            'branch_entity_id' => $branchEntityId ?? null,
                        ]);
                    }

                return back()->with('success', 'Data successfully uploaded.');
            }
        }else{
            return back()->with('error', 'Data Not uploaded.');

        }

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

        if ($payRegister) {
            // Extract the required details from the JSON in emp_details
            $empDetails = json_decode($payRegister->emp_details, true);

            return response()->json([
                'employee_id' => $payRegister->employee_id,
                'branch_name' => $payRegister->branch_name,
                $empDetails
            
                


            ]);   
        }

        return response()->json(['error' => 'Employee details not found.'], 404);
    }

    

}
