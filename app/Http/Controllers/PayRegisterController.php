<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\ContentRegister;
use App\Models\State;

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

    public function showPayRegForm(Request $request)
    {
        // Specify files for modal pop-ups 
        $data['modelPopFiles'] = [
            'PayRegister.pay_register_UploadFile_pop_up',
            'PayRegister.pay_register_AddNew_pop_up',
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
    
        // Fetch company hierarchy
        $data['companies'] = app(CompanyHierarchyController::class)->getCompanyHierarchy();
    
        // Fetch geographic entities
        $data['statesandcitiesandzones'] = app(GeographicEntityController::class)->geographicEntities();
    
        // Pass the data to the view
        $data['page'] = "PayRegister.pay_register_list";
        return view('admin-main-view')->with($data);
    }
    
    public function uploadFile(Request $request)
    {
        // Validate if the file is uploaded
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companySelect' => 'required',
            'entitySelect' => 'required',
            'branchSelect' => 'required',
        ]);
    
        try {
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
            $sampleFilePath = 'uploads/PayRegSample.xlsx';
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
                ->join('identity_information as idn', 'idn.emp_personal_details_id', '=', 'ep.emp_per_id')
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
                    'ed.department_name',
                    'idn.pan_card_number',
                    'sta.state_name',
                    'city.city_name'
                )
                ->get()
                ->keyBy('employee_id');
    
            // Compare uploaded data with employee data
            $comparisonResults = [];
            $notFoundEmployees = [];
            foreach ($formattedData as $row) {
                $employeeId = $row['EMPLOYEE NO'] ?? null;
    
                if ($employeeId && isset($employees[$employeeId])) {
                    $employee = $employees[$employeeId];
    
                    // Process JOIN DATE if it exists
                    if (!empty($row['JOIN DATE'])) {
                        try {
                            $dateSerial = (int)$row['JOIN DATE'];
                            $formattedDate = Carbon::createFromFormat('Y-m-d', '1900-01-01')
                                ->addDays($dateSerial - 2)
                                ->format('d-m-Y');
                            $row['JOIN DATE'] = $formattedDate;
                        } catch (\Exception $e) {
                            $row['JOIN DATE'] = 'Invalid Date';
                        }
                    }
    
                    $comparisonResults[] = array_merge($row, ['status' => 'Match', 'emp_comapny_job_id' => $employee->emp_comapny_job_id]);
                } else {
                    $comparisonResults[] = array_merge($row, ['status' => 'Employee not found']);
                    $notFoundEmployees[] = $employeeId ?? 'Unknown';
                }
            }
    
            // If employees not found, return the error
            if (!empty($notFoundEmployees)) {
                return back()->with('error', 'Employee(s) not found for Branch: ' . implode(', ', $notFoundEmployees));
            }
    
            // Insert comparison results into database (example logic)
            foreach ($comparisonResults as $result) {
                DB::table('pay_register')->insert([
                    'employee_id' => $result['emp_comapny_job_id'] ?? null,
                    'emp_details' => json_encode($result),
                    'monthly_start_date' => $request->starting_date ?? null,
                    'monthly_end_date' =>  $request->ending_date  ?? null,
                ]);
            }
    
            
            return back()->with('success', 'File uploaded and processed successfully.');
        } catch (\Exception $e) {
            Log::error('Error uploading file: ' . $e->getMessage());
            return back()->with('error', 'Error processing the file. Please check the format and try again.');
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
    



    

}
