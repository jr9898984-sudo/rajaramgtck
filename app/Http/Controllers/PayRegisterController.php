<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\State;
use App\Models\City;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Add this import
use Illuminate\Support\Facades\Storage;


class PayRegisterController extends Controller
{
    //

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

    public function showPayRegForm()
    {
  
    
    
        // Specify files for modal pop-ups
        $data['modelPopFiles'] = ['PayRegister.pay_register_UploadFile_pop_up', 'PayRegister.pay_register_AddNew_pop_up'];
    
   
        // Pass the data to the view
        $data['page'] = "PayRegister.pay_register_list";
        return view('admin-main-view')->with($data);
    }
    public function uploadFile(Request $request)
{
    // Check if file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Validate the uploaded file
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
    ]);

    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $filePath = $file->storeAs('uploads/PayRegister/', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/PayRegister/' . $fileName);

    // Check if file exists after upload
    if (!file_exists($fullPath)) {
        return back()->with('error', 'File not found.');
    }

    try {
        // Load Excel data into an array
        $rows = Excel::toArray([], $fullPath); // Returns all sheets as an array
        $sheet = $rows[0] ?? []; // Assuming single sheet, get the first sheet

        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }

        // Extract the first row as column headers
        $headers = $sheet[0];

        // Map the remaining rows using the extracted headers
        $formattedData = [];
        foreach (array_slice($sheet, 1) as $row) {
            $formattedData[] = array_combine($headers, $row);
        }

        // Fetch employee data from the database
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
                ['ec.company_id', 2],
                ['ec.company_entity_id', 4],
                ['ec.company_branch_id', 5]
            ])
            ->select(
                'ec.employee_id',
                'ec.company_branch_id',
                'ed.department_name',
                'idn.pan_card_number',
                'sta.state_name',
                'city.city_name'
            )
            ->get();

        // Get employee details as arrays
        $employeeDetails = $employees->keyBy('employee_id')->map(function($employee) {
            return [
                'employee_id' => $employee->employee_id,
                'company_branch_id' => $employee->company_branch_id,
                'department_name' => $employee->department_name,
                'pan_card_number' => $employee->pan_card_number,
                'state_name' => $employee->state_name,
                'city_name' => $employee->city_name,
            ];
        });

        // Prepare the comparison results
        $comparisonResults = [];
        foreach ($formattedData as $row) {
            // Extract employee details from the row (ensure the column names match exactly)
            $employeeId = $row['EMPLOYEE NO'] ?? null;
            $departmentName = $row['Department'] ?? null;
            $panCardNumber = $row['PAN NO'] ?? null;
            $stateName = $row['STATE'] ?? null;
            $cityName = $row['LOCATION/CITY'] ?? null;

            // Check if employee details exist in the database
            if ($employeeId && isset($employeeDetails[$employeeId])) {
                $employee = $employeeDetails[$employeeId];

                // Compare all relevant details
                if (
                    $employee['department_name'] === $departmentName &&
                    $employee['pan_card_number'] === $panCardNumber &&
                    $employee['state_name'] === $stateName &&
                    $employee['city_name'] === $cityName
                ) {
                    // If all fields match, add the row to comparisonResults with 'Match' status
                    $comparisonResults[] = array_merge($row, ['status' => 'Match']);
                } else {
                    // If there's a mismatch, add the row with 'Mismatch' status and database values
                    $comparisonResults[] = array_merge($row, [
                        'status' => 'Mismatch',
                        'db_department_name' => $employee['department_name'],
                        'db_pan_card_number' => $employee['pan_card_number'],
                        'db_state_name' => $employee['state_name'],
                        'db_city_name' => $employee['city_name'],
                    ]);
                }
            } else {
                // If employee not found, mark as 'Employee not found'
                $comparisonResults[] = array_merge($row, [
                    'status' => 'Employee not found',
                ]);
            }
        }

        // Export the comparison results to Excel (uncomment when needed)
dd($comparisonResults);
    } catch (\Exception $e) {
        return back()->with('error', 'Error reading the file. Please check the file format.');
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
