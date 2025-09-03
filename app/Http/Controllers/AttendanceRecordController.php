<?php

namespace App\Http\Controllers;

use Carbon\Carbon;  
use App\Models\State;
use App\Models\City;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Add this import
use Illuminate\Support\Facades\Storage;

use App\Models\AttendanceRecord;

class AttendanceRecordController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    // public function index()
    // {
    //     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    //     // Set the page for the view
    //     $data['page'] = "attendence.attedence_record_list";
    //     $query = AttendanceRecord::select(
    //         'emp_attendance_records.*',
    //        'emp_company_table.employee_id',
    //        )
    //        ->leftJoin('emp_company_table', 'emp_attendance_records.employee_id', '=', 'emp_company_table.employee_personal_id')
    //        ->where('emp_attendance_records.is_active', 1);
    //        $data['attendance'] = $query->get();
    //     return view('admin-main-view')->with($data);
    // }

    public function index(Request $request)
    {
        // Initialize data
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Set the page for the view
        $data['page'] = "attendence.attedence_record_list";
    
        // Start building the query for payroll list
        $query = AttendanceRecord::select(
                'emp_attendance_records.*',
                'emp_company_table.employee_id',
                'emp_company_table.company_branch_id'  // Include company_branch_id from emp_company_table
            )
            ->leftJoin('emp_company_table', 'emp_attendance_records.employee_id', '=', 'emp_company_table.employee_personal_id')
            ->where('emp_attendance_records.is_active', 1);
    
            // $data['attedancePopFiles'] = ['attendence.attendence-record-UploadFile-pop-up'];

        // Apply branch filter if provided
        if ($request->has('branchSelect') && !empty($request->branchSelect)) {
            $query->where('emp_company_table.company_branch_id', $request->branchSelect); // Filter by company_branch_id
        }
    
        // Execute the query and get payroll data
        $data['attendance'] = $query->get();
    
        return view('admin-main-view')->with($data);
    }
    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $emp_attendance_record_id = $request->query('emp_attendance_record_id');

        if ($emp_attendance_record_id) {
            $query = AttendanceRecord::select(
                'emp_attendance_records.*',
                'emp_company_table.*'
            )
            ->leftJoin('emp_company_table', 'emp_attendance_records.employee_id', '=', 'emp_company_table.employee_personal_id')
            ->where('emp_attendance_records.emp_attendance_record_id', $emp_attendance_record_id);
        
            $data['attendance'] = $query->first(); // Fetch a single record
            $data['edit'] = true; 
        } else {
            $data['edit'] = false; 
        }
                $data['page'] = "attendence.add_attendence_record";
        return view('admin-main-view')->with($data);
    }

    public function getEmployeesByBranch(Request $request)
{
    $branchId = $request->branch_id;

    // Ensure you're getting the branchId
    if (!$branchId) {
        return response()->json(['error' => 'Branch ID is required'], 400);
    }

    // Fetch employees based on branch_id
    $employees = DB::table('emp_company_table')
        ->where('company_branch_id', $branchId)
        ->get(['employee_personal_id', 'employee_id']);

    if ($employees->isEmpty()) {
        return response()->json(['error' => 'No employees found for the given branch'], 404);
    }

    return response()->json($employees);
}

    
    public function storeOrUpdate(Request $request, $emp_attendance_record_id = null)
    {     
        $validated = $request->validate([
            'employee_id' => 'required',
            'date' => 'required|date',
            'check_in' => 'required',
            'check_out' => 'required|string|max:50',
            'status' => 'required',
        ]);

        if ($emp_attendance_record_id) {
            $attendance = AttendanceRecord::findOrFail($emp_attendance_record_id);
            $attendance->update($validated);
            $message = 'attendance updated successfully!';
        } else {
            AttendanceRecord::create($validated);
            $message = 'attendance created successfully!';
        }
        return redirect()->route('attendence-record.index')->with('success', $message);
    }

    public function destroy($attendence)
    {
        try {
            // Find the leave policy by ID
            $attendence = AttendanceRecord::findOrFail($attendence);
    
            // Check if the policy is already inactive
            if ($attendence->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('leave-policies.index')->with('success', 'The payroll is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $attendence->is_active = 0;
            $attendence->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('attendence-record.index')->with('success', 'The Attendence record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('attendence-record.index')->with('error', 'Attendence record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('attendence-record.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('attendence-record.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }


    public function uploadAttendanceRecordFile(Request $request)
    {
        // Check if file is uploaded
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }
    
        // Validate the uploaded file
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        ]);
    
        // Get the uploaded file and its details
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    
        // Handle file storage
        $filePath = $file->storeAs('uploads', $fileName, 'public');  // Save the file to public storage
        $fullPath = storage_path('app/public/uploads/' . $fileName);  // Get the full path of the uploaded file
    
        // Check if file exists after upload
        if (!file_exists($fullPath)) {
            return back()->with('error', 'File not found.');
        }
    
        // Load Excel or CSV
        try {
            $data['excelList'] = Excel::toArray([], $fullPath);
        } catch (\Exception $e) {
            return back()->with('error', 'Error reading the file. Please check the file format.');
        }
    

        
        // Prepare the file path for the sample Excel file
        $sampleFilePath = 'uploads/ASR2.xlsx';
    
        // Check if sample file exists and process it
        if (Storage::disk('public')->exists($sampleFilePath)) {
            $sampleFilePath = Storage::disk('public')->path($sampleFilePath);
            $data['sampleexcelList'] = Excel::toArray([], $sampleFilePath);
    
            // Format dates in the sample Excel data
          
        }
    
        // Compare headers between uploaded file and sample file with normalization
        $uploadedHeaders = $data['excelList'][0][0] ?? null;
        $sampleHeaders = $data['sampleexcelList'][0][0] ?? null;

        if ($uploadedHeaders && $sampleHeaders) {
            // Normalize headers: Convert to lowercase and trim spaces
            $normalizedUploadedHeaders = array_map(fn($header) => strtolower(trim($header)), $uploadedHeaders);
            $normalizedSampleHeaders = array_map(fn($header) => strtolower(trim($header)), $sampleHeaders);

            // Compare normalized headers
            if ($normalizedUploadedHeaders !== $normalizedSampleHeaders) {
                $errorMessage = 'Invalid header format. Please ensure the headers in the uploaded file match the required format.';
                return redirect()->back()->with('error', $errorMessage);
            }
        } else {
            return redirect()->back()->with('error', 'Missing headers in one or both sheets.');
        }



        // Process Excel files (XLSX, XLS)
        if (in_array($extension, ["xlsx", "xls"])) {
            foreach ($data['excelList'][0] as $key => $row) {
                // Skip header row
                if ($key == 0) continue;
    
                // Convert Excel date to readable format
                $dateSerial = $row[1];  // Assuming the date is in the second column
                $formattedDate = Carbon::createFromFormat('Y-m-d', '1900-01-01')
                    ->addDays($dateSerial - 2)  // Adjust for Excel's leap year bug
                    ->format('d-m-Y');
    
                // Convert decimal times (check-in and check-out) to HH:mm:ss format
                $checkIn = $this->decimalToTime($row[2]);  // Assuming column 3 is Check-In time
                $checkOut = $this->decimalToTime($row[3]);  // Assuming column 4 is Check-Out time
    
                // Replace the date serial with formatted date
                $data['excelList'][0][$key][1] = $formattedDate;
                $data['excelList'][0][$key][2] = $checkIn;
                $data['excelList'][0][$key][3] = $checkOut;
            }
        }
    
    
        // Initialize arrays to hold insert and error data
        $insert_arrays = [];
        $error_lists = [];
        $allData = $data['excelList'][0];  // Get the actual Excel data
    
        // Process each row in the data
        foreach ($allData as $key => $holiday) {
            // Skip header row
            if ($key == 0) continue;
    
            // Ensure employee_id exists in the emp_company_table
            $employeeExists = \DB::table('emp_company_table')
                                 ->where('employee_id', $holiday[0])  // Assuming employee_id is in the first column
                                 ->first(); // Use first() to get a single record
    
            if ($employeeExists) {
                // Insert valid data into insert_arrays
                $insert_arrays[] = [
                    'employee_id' => $employeeExists->employee_personal_id,
                    'date' => date('Y-m-d', strtotime($holiday[1])),  // Assuming column 2 is the date
                    'check_in' => $holiday[2],  // Store check-in time as 'HH:mm:ss'
                    'check_out' => $holiday[3], // Store check-out time as 'HH:mm:ss'
                    'status' => $holiday[4],    // Assuming column 5 is the status (e.g., Present)
                ];
            } else {
                // If employee doesn't exist, add the row to the error list
                $error_lists[] = $holiday;
            }
        }
    
        // Insert valid data into the database
        if (!empty($insert_arrays)) {
            foreach ($insert_arrays as $data) {
                // Insert attendance record into the database
                AttendanceRecord::insert([
                    'employee_id' => $data['employee_id'],
                    'date' => $data['date'],
                    'check_in' => $data['check_in'],
                    'check_out' => $data['check_out'],
                    'status' => $data['status'],
                ]);
            }
        }
    
        // Return to the upload form with success message
        return redirect('/attendence-record')->with('success', 'Attendance records successfully inserted!');
    }
    
    // Helper function to convert decimal time into HH:mm:ss format
    private function decimalToTime($decimal)
    {
        if ($decimal === null || $decimal === '') {
            return null;  // Handle null or empty decimal values
        }
    
        // Convert decimal time to hours
        $hours = floor($decimal * 24);  // Get hours by multiplying decimal by 24
        $minutes = floor(($decimal * 24 - $hours) * 60);  // Get minutes
        $seconds = floor(($decimal * 24 * 60 - $hours * 60 - $minutes) * 60);  // Get seconds
    
        // Format the time as HH:mm:ss
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }
    
}    