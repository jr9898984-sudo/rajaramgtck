<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PayrollUploadFileController extends Controller
{
    
    public function storePayroll(Request $request)
{
    
    // Validate the incoming data
        $validatedData = $request->validate([
        'employee_id' => 'required|exists:employees,id',  // Ensure the employee exists in the database
        'payroll_month' => 'required|date_format:Y-m',    // Ensure the format is Year-Month (e.g., 2024-12)
        'gross_salary' => 'required|numeric',              // Ensure it's a valid numeric value
        'deductions' => 'required|string|max:50',          // Ensure deductions is a string with max length 50
        'net_salary' => 'required|numeric',                // Ensure it's a valid numeric value
        'pay_date' => 'nullable|date',                      // Ensure it's a valid date (nullable)
    ]);

    try {
        // Check if there is an existing record for the employee and payroll month
        $existingPayroll = DB::table('payrolls')
            ->where('employee_id', $request->employee_id)
            ->where('payroll_month', $request->payroll_month)
            ->first();

        if ($existingPayroll) {
            return redirect()->back()->with('error', 'Payroll record already exists for this employee for the selected month.');
        }

        // Insert new payroll data into the database
        DB::table('payrolls')->insert([
            'employee_id' => $request->input('employee_id'),
            'payroll_month' => $request->input('payroll_month'),
            'gross_salary' => $request->input('gross_salary'),
            'deductions' => $request->input('deductions'),
            'net_salary' => $request->input('net_salary'),
            'pay_date' => $request->input('pay_date'),  // Optional, might be null
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Payroll information saved successfully.');

    } catch (\Exception $e) {
        // Log error and return user-friendly message
        Log::error('Error saving payroll information: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to save payroll information: ' . $e->getMessage());
    }
}



    public function uploadPayrollFile(Request $request)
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
        
            // Process Excel files (XLSX, XLS)
            if (in_array($extension, ["xlsx", "xls"])) {
                foreach ($data['excelList'][0] as $key => $row) {
                    // Skip header row
                    if ($key == 0) continue;
        
                   
                }
            }
            
            // Prepare the file path for the sample Excel file
            $sampleFilePath = 'uploads/Payroll.xlsx';
        
            // Check if sample file exists and process it
            if (Storage::disk('public')->exists($sampleFilePath)) {
                $sampleFilePath = Storage::disk('public')->path($sampleFilePath);
                $data['sampleexcelList'] = Excel::toArray([], $sampleFilePath);
        
                // Format dates in the sample Excel data
                foreach ($data['sampleexcelList'][0] as $key => $row) {
                    if ($key == 0) continue; // Skip header row
                    

                }
            }
            
            // Compare headers between uploaded file and sample file
            $excelListHeaders = $data['excelList'][0][0] ?? null;
            $sampleExcelListHeaders = $data['sampleexcelList'][0][0] ?? null;
        
            if ($excelListHeaders && $sampleExcelListHeaders) {
                if ($excelListHeaders !== $sampleExcelListHeaders) {
                    $errorMessage = 'Invalid header format. Please make sure the headers match.';
                    return redirect()->back()->with('error', $errorMessage);
                }
            } else {
                return redirect()->back()->with('error', 'Missing headers in one or both sheets.');
            }

        // Initialize arrays to hold insert and error data
        $insert_arrays = [];
        $error_lists = [];
        $allData = $data['excelList'][0];  // Get the actual Excel data
        
        // Get all employees for matching
        $employees = DB::table('emp_company_table')->select('employee_id', 'employee_personal_id')->get()->toArray();
        
        // Process each row in the data
        foreach ($allData as $key => $payroll) {
            // Skip header row if it exists
            if ($key == 0) {
                continue;

            }
            

                $employee = collect($employees)->firstWhere('employee_id', $payroll[0]);
            
                if ($employee) {
                    // Handle payroll month (Column 1)
    if ($payroll[1]) {
        // If $payroll[1] is an Excel serial number (e.g., 44197 for 2021-01-01)
        if (is_numeric($payroll[1])) {
            $payMonth = Carbon::createFromFormat('Y-m-d', '1900-01-01')  // Excel base date
                ->addDays($payroll[1] - 2)  // Adjust for Excel's leap year bug
                ->format('Y-m');  // Format as Y-m (e.g., 2021-01)
        } else {
            // If it's a string in a valid format like '2021-01'
            $payMonth = Carbon::parse($payroll[1])->format('Y-m');
        }
    } else {
        // Fallback to default month if $payroll[1] is empty
        $payMonth = Carbon::createFromFormat('Y-m', '2014-01')->format('Y-m');
    }

    // Handle pay date (Column 5 - Excel serial number)
    if ($payroll[5]) {
        // Convert Excel serial number to a date
        $excelDate = $payroll[5];  // Excel serial number
        $payDate = Carbon::createFromFormat('Y-m-d', '1900-01-01')  // Excel base date
            ->addDays($excelDate - 2)  // Adjust for Excel leap year bug
            ->format('Y-m-d');  // Convert to Y-m-d format
    } else {
        // Fallback to a default date if no valid Excel date is present
        $payDate = Carbon::createFromFormat('Y-m-d', '2014-01-01')->format('Y-m-d');
    }
                          
                        $insert_array = [
                            'employee_id' => $employee->employee_personal_id,
                            'payroll_month' => $payMonth,  // Assuming column 1 is the payroll month
                            'gross_salary' => $payroll[2],   // Assuming column 2 is the gross salary
                            'deductions' => $payroll[3],     // Assuming column 3 is the deductions
                            'net_salary' => $payroll[4],
                            'pay_date' => $payDate,
                        ];
                    
                        array_push($insert_arrays, $insert_array);
                    } else {
                        $error_lists[] = $payroll;  // Invalid date format, push to error list
                    }
                }
            


        // Insert valid data into the database
        if (!empty($insert_arrays)) {
            foreach ($insert_arrays as $data) {
                // Check if the payroll record already exists for the employee and payroll month
                $exists = DB::table('payrolls')
                    ->where('employee_id', $data['employee_id'])
                    ->where('payroll_month', $data['payroll_month'])
                    ->exists();

                // Insert only if the record doesn't exist
                if (!$exists) {
                    DB::table('payrolls')->insert($data);
                }
            }
        }

        // Return to the upload form or a success page
        return back()->with('success', 'Payroll file uploaded successfully!');
    }

}
