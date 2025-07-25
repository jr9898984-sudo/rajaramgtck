<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContentRegister;
use App\Models\EaseComplianceLWFModel;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use App\Exports\MismatchedEmployeeExport;
use App\Exports\EaseComplianceSampleExcel;

class EaseOfComplianceLWFController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    
    public function index(Request $request)
    {
        // Fetch company hierarchy
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Build the compliance query
        $query = EaseComplianceLWFModel::join('emp_company_table', 'ease_compliance_lwf.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
            ->join('company_branch', 'ease_compliance_lwf.branch_entity_id', '=', 'company_branch.branch_entity_id')
            ->join('sub_pay_reg', 'ease_compliance_lwf.branch_entity_id', '=', 'sub_pay_reg.branch_entity_id')
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id') // Joining states table
            ->leftJoin('pay_register', function ($join) {
                $join->on('pay_register.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
                     ->where('pay_register.is_active', 1);
            }) // Using LEFT JOIN to prevent duplication issues
            ->select(
                'ease_compliance_lwf.branch_entity_id',
                DB::raw("MAX(ease_compliance_lwf.ease_compliance_date) as ease_compliance_date"),
                'ease_compliance_lwf.category',

                'emp_company_table.employee_id',
                'company_branch.branch_name',
                'company_branch.branch_prefix',
                'states.id as state_id',
                'states.state_name'
            )
            ->where('ease_compliance_lwf.is_active', 1)
            ->groupBy(
                'ease_compliance_lwf.branch_entity_id',
                'ease_compliance_lwf.category',
                'emp_company_table.employee_id',
                'company_branch.branch_name',
                'states.id',
                'states.state_name',
                DB::raw("DATE_FORMAT(ease_compliance_lwf.ease_compliance_date, '%Y-%m')")
            );
            
    
        // Apply branch filter if provided
        if ($request->filled('branch')) {
            $query->where('ease_compliance_lwf.branch_entity_id', $request->get('branch'));
        }
    
        // Get the filtered results
        $data['compliance'] = $query->get();
    
        // Specify the page for rendering
        $data['page'] = 'complianceRegister.compliance_lwf';
    
        // Return the view with data
        return view('admin-main-view', $data);
    }
    
    public function uploadFile(Request $request)
    {
        // Validate file and form inputs
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companySelect' => 'required',
            'entitySelect' => 'required',
            'branchSelect' => 'required',
            'ease_compliance_date' => 'required',
        ]);
    
        $companyId = $request->input('companySelect');
        $entityId = $request->input('entitySelect');
        $branchId = $request->input('branchSelect');
        $ease_compliance_date = $request->input('ease_compliance_date');
    
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }
    
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads/PayRegister/', $fileName, 'public');
        $fullPath = storage_path('app/public/uploads/PayRegister/' . $fileName);
    
        $rows = Excel::toArray([], $fullPath);
        $sheet = $rows[0] ?? [];
    
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }
    
        $headers = array_filter(array_map('trim', $sheet[0]), function ($header) {
            return $header !== '';
        });

            
        $contentRegister = ContentRegister::select('header_details')
        ->where('page_name', 'ease-compliance-lwf')
        ->where('is_active', 1)
        ->first();
    
        if (!$contentRegister) {
            return back()->withErrors(['error' => 'Content register not found or inactive.']);
        }
    

        $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
        }    

        $formattedData = [];
        foreach (array_slice($sheet, 1) as $row) {
            $row = array_map(function ($value) {
                return trim((string) $value);
            }, array_slice($row, 0, count($headers)));
            
            $formattedData[] = array_combine($headers, $row);
        }
 
        // Fetch employees from the database
        $employees = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->where([
                ['ec.company_id', $companyId],
                ['ec.company_entity_id', $entityId],
                ['ec.company_branch_id', $branchId],
            ])
            ->select('ec.employee_id', 'cb.branch_state_id')
            ->get()
            ->keyBy('employee_id');

        $comparisonResults = [];
        $errors = [];
        $processedEmployeeIds = [];
    
        // Category Mapping
        $categoryMapping = [
            'High Skilled' => 'highly_skilled',
            'Skilled' => 'skilled',
            'Semi Skilled' => 'semi_skilled',
            'Unskilled' => 'unskilled',
        ];
    
        foreach ($formattedData as $row) {
            $branchCode = $row['BRANCH_CODE'] ?? null;
            $employeeId = $row['EMP_CODE'] ?? null;
            $category = $row['CATEGORY'] ?? null;
    
            if ($employeeId && in_array($employeeId, $processedEmployeeIds)) {
                $errors[] = "Duplicate employee ID: $employeeId";
                continue;
            }
    
            $processedEmployeeIds[] = $employeeId;

            if ($employeeId && isset($employees[$employeeId])) {
                $employee = $employees[$employeeId];
                $stateId = $employee->branch_state_id;
    
                // Fetch pay register JSON data
                $attendanceRegister = DB::table('attendance_register')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->where('emp_company_table.employee_id', $employeeId)
                ->select(
                    'attendance_register.emp_details',
                    'emp_company_table.employee_personal_id',
                    'attendance_register.monthly_start_date' // <-- Added this line
                )
                ->first();


                $empDetails = json_decode($attendanceRegister->emp_details ?? '{}', true);
                $empBasicWages = $empDetails['EAGES_fIXED_INCLUDING_VDA'] ?? 0;

                // Check if any data exists in new_notification_skilled_wages for the state
                $wageDataExists = DB::table('new_notification_skilled_wages')
                ->where('state_id', $stateId)
                ->exists();

                if (!$wageDataExists) {
                $stateName = DB::table('states')->where('id', $stateId)->value('state_name');
                $errors[] = "Error: No compliance skill wages data found for state '{$stateName}'. Please upload minimum wages data before proceeding.";
                continue;
                }

                // Retrieve the most recent notification before or on the attendance date
                $currentNotification = DB::table('new_notification_skilled_wages')
                ->where('state_id', $stateId)
                ->where('notification_date', '<=', $attendanceRegister->monthly_start_date)
                ->orderBy('notification_date', 'desc')
                ->first();
                // Retrieve the next future notification after the attendance date
                $nextNotification = DB::table('new_notification_skilled_wages')
                ->where('state_id', $stateId)
                ->where('notification_date', '>', $attendanceRegister->monthly_start_date)
                ->orderBy('notification_date', 'asc')
                ->first();

                // Define the valid date range for the notification
                $startDate = $currentNotification->notification_date;
                $endDate = $nextNotification->notification_date ?? '2099-12-31'; // Default if no future notification exists

                // Validation logic to ensure the attendance date falls within the valid notification period
                if (strtotime($attendanceRegister->monthly_start_date) >= strtotime($startDate) &&
                strtotime($attendanceRegister->monthly_start_date) < strtotime($endDate)) {

                // Assign valid wages data from the current notification
                $validWagesData = $currentNotification;
                } else {
                // Fetch the state name for better error clarity
                $stateName = DB::table('states')->where('id', $stateId)->value('state_name');
                $errors[] = "Error: Attendance data does not match valid notification period for state '{$stateName}'.";
                }

                // Map category to correct database column
                $categoryKey = $categoryMapping[$category] ?? null;

                if ($validWagesData && $categoryKey && isset($validWagesData->{$categoryKey})) {
                $minWageValue = $validWagesData->{$categoryKey};
                } else {
                $minWageValue = 0; // Default if no category value is found
                }

                // Calculate daily wages by dividing by 26
                $minWageValueDaily = $minWageValue / 26;
                $empBasicWagesDaily = $empBasicWages / 26;

                // Compare daily wages
                if ($empBasicWagesDaily < $minWageValueDaily) {
                $errors[] = "Employee ID {$employeeId} has wages lower than required for category '{$category}'. Attendance Register EAGES_fIXED_INCLUDING_VDA Wages (Daily): {$empBasicWagesDaily}, Minimum Wages (Daily): {$minWageValueDaily}.";
                }

    
                    $comparisonResults[] = array_merge($row, ['status' => 'Valid']);
                } else {
                    $errors[] = "Employee ID {$employeeId} not found in the database.";
                }
            }
    
            // If there are errors, return without proceeding further
            if (!empty($errors)) {
                session()->flash('error', implode('<br>', $errors));
                return back();
            }
    
        // Save valid data to the database
        foreach ($comparisonResults as $result) {
            $payRegister = DB::table('pay_register')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->select('emp_company_table.employee_personal_id','emp_company_table.emp_comapny_job_id')
                ->where('emp_company_table.employee_id', $result['EMP_CODE'])
                ->first();
    
            if ($payRegister) {
                EaseComplianceLWFModel::create([
                    'employee_id' => $payRegister->emp_comapny_job_id,
                    'category' => $result['CATEGORY'],
                    'branch_entity_id' => $branchId,
                    'ease_compliance_date' => $ease_compliance_date,
                ]);
            } else {
                session()->flash('error', "Employee ID {$result['EMP_CODE']} not found in pay_register.");
            }
        }
    
        return back()->with('success', 'Data successfully uploaded.');
    }
      private function processEmployeeData($data, $employees)
  {
    $comparisonResults = [];
    $duplicates = [];
    $notFound = [];
    $processedEmployeeIds = [];

    foreach ($data as $row) {
        $employeeId = $row['EMP_CODE'] ?? null;
        $basicWages = $row['BASIC'] ?? 0; // Ensure the field is correctly referenced
        $category = $row['CATEGORY'] ?? null;


        // Handle duplicates
        if ($employeeId) {
            if (in_array($employeeId, $processedEmployeeIds)) {
                $duplicates[] = $employeeId;
                continue;
            }
            $processedEmployeeIds[] = $employeeId;
        }

        // Check if employee exists
        if ($employeeId && isset($employees[$employeeId])) {
            $employee = $employees[$employeeId];

            // Check if BASIC wages are valid
            if ($basicWages == 0) {
                $notFound[] = "Employee ID {$employeeId} has no Basic Wages provided.";
                continue;
            }

            // Validate wages
            $isValidWage = $this->validateWages($employee, $category, $basicWages);
            if (!$isValidWage) {
                $employeeState = $employee->branch_state_id;
                $minWages = DB::table('new_notification_skilled_wages')
                    ->where('state_id', $employeeState)
                    ->select($category)
                    ->first();
                $minWageValue = $minWages->{$category} ?? 'not defined';
                $errorMessage = "Employee ID {$employeeId} has a wage mismatch for category '{$category}'. Basic wages ({$basicWages}) are below the minimum threshold ({$minWageValue}).";

                return back()->with('error', $errorMessage); // Stop upload and return error
            }

            $comparisonResults[] = array_merge($row, [
                'emp_company_job_id' => $employee->emp_comapny_job_id,
                'status' => 'Valid',
            ]);
        } else {
            $notFound[] = $employeeId;
        }
    }

    return [$comparisonResults, $duplicates, $notFound];
}

private function validateWages($employee, $category, $basicWages)
{
    $wageThresholds = DB::table('new_notification_skilled_wages')
        ->where('state_id', $employee->branch_state_id)
        ->select('highly_skilled', 'skilled', 'semi_skilled', 'unskilled')
        ->first();

    if (!$wageThresholds) {
        return false;
    }

    switch ($category) {
        case 'highly_skilled':
            return $basicWages >= $wageThresholds->highly_skilled;
        case 'skilled':
            return $basicWages <= $wageThresholds->skilled;
        case 'semi_skilled':
            return $basicWages <= $wageThresholds->semi_skilled;
        case 'unskilled':
            return $basicWages <= $wageThresholds->unskilled;
        default:
            return false;
    }
}

public function downloadSampleCompliance()
{
    return Excel::download(new EaseComplianceSampleExcel, 'Ease_compliance_lwf.xlsx');
}



 public function processUpload( $filePath,  $formData,  $userId)
    {


           $fullPath = public_path('storage/' . $filePath);

            if (!file_exists($fullPath)) {
                throw new \Exception("File not found at path: $fullPath");
            }

            // Read all sheets data from Excel file
            $allSheetsData = Excel::toArray([], $fullPath);

            // Flatten all sheets rows into a single array of rows
            $data = collect($allSheetsData)->flatten(1)->toArray();

                $request = Request::create('', 'POST', [
                    'file'          => $data,
                    'companySelect' => $formData['companySelect'],
                    'entitySelect'  => $formData['entitySelect'],
                    'branchSelect'  => $formData['branchSelect'],
                    'date_range'    => $formData['date_range'],
                ]);
            $companyId = $request->input('companySelect');
            $entityId = $request->input('entitySelect');
            $branchId = $request->input('branchSelect');
            $ease_compliance_date = $request->input('date_range');
    
        $file =  $request->input('file');
       
    
        $headers = array_filter(array_map('trim', $file[0]), function ($header) {
            return $header !== '';
        });


            
        $contentRegister = ContentRegister::select('header_details')
        ->where('page_name', 'ease-compliance-lwf')
        ->where('is_active', 1)
        ->first();
    
        if (!$contentRegister) {
            return back()->withErrors(['error' => 'Content register not found or inactive.']);
        }
    

        $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
        }    

        $formattedData = [];
        foreach (array_slice($file, 1) as $row) {
            $row = array_map(function ($value) {
                return trim((string) $value);
            }, array_slice($row, 0, count($headers)));
            
            $formattedData[] = array_combine($headers, $row);
        }
 
        // Fetch employees from the database
        $employees = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->where([
                ['ec.company_id', $companyId],
                ['ec.company_entity_id', $entityId],
                ['ec.company_branch_id', $branchId],
            ])
            ->select('ec.employee_id', 'cb.branch_state_id')
            ->get()
            ->keyBy('employee_id');

        $comparisonResults = [];
        $errors = [];
        $processedEmployeeIds = [];
    
        // Category Mapping
        $categoryMapping = [
            'High Skilled' => 'highly_skilled',
            'Skilled' => 'skilled',
            'Semi Skilled' => 'semi_skilled',
            'Unskilled' => 'unskilled',
        ];
    
        foreach ($formattedData as $row) {
            $branchCode = $row['BRANCH_CODE'] ?? null;
            $employeeId = $row['EMP_CODE'] ?? null;
            $category = $row['CATEGORY'] ?? null;
    
            if ($employeeId && in_array($employeeId, $processedEmployeeIds)) {
                $errors[] = "Duplicate employee ID: $employeeId";
                continue;
            }
    
            $processedEmployeeIds[] = $employeeId;

            if ($employeeId && isset($employees[$employeeId])) {
                $employee = $employees[$employeeId];
                $stateId = $employee->branch_state_id;
    
                // Fetch pay register JSON data
                $attendanceRegister = DB::table('monthly_attendance_records')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->where('emp_company_table.employee_id', $employeeId)
                ->select(
                    'monthly_attendance_records.EAGES_fIXED_INCLUDING_VDA',
                    'emp_company_table.employee_personal_id',
                    'monthly_attendance_records.monthly_start_date' // <-- Added this line
                )
                ->first();


                $empBasicWages = $attendanceRegister->EAGES_fIXED_INCLUDING_VDA ?? 0;

                // Check if any data exists in new_notification_skilled_wages for the state
                $wageDataExists = DB::table('new_notification_skilled_wages')
                ->where('state_id', $stateId)
                ->exists();

                if (!$wageDataExists) {
                $stateName = DB::table('states')->where('id', $stateId)->value('state_name');
                $errors[] = "Error: No compliance skill wages data found for state '{$stateName}'. Please upload minimum wages data before proceeding.";
                continue;
                }

                // Retrieve the most recent notification before or on the attendance date
                $currentNotification = DB::table('new_notification_skilled_wages')
                ->where('state_id', $stateId)
                ->where('notification_date', '<=', $attendanceRegister->monthly_start_date)
                ->orderBy('notification_date', 'desc')
                ->first();
                // Retrieve the next future notification after the attendance date
                $nextNotification = DB::table('new_notification_skilled_wages')
                ->where('state_id', $stateId)
                ->where('notification_date', '>', $attendanceRegister->monthly_start_date)
                ->orderBy('notification_date', 'asc')
                ->first();

                // Define the valid date range for the notification
                $startDate = $currentNotification->notification_date;
                $endDate = $nextNotification->notification_date ?? '2099-12-31'; // Default if no future notification exists

                // Validation logic to ensure the attendance date falls within the valid notification period
                if (strtotime($attendanceRegister->monthly_start_date) >= strtotime($startDate) &&
                strtotime($attendanceRegister->monthly_start_date) < strtotime($endDate)) {

                // Assign valid wages data from the current notification
                $validWagesData = $currentNotification;
                } else {
                // Fetch the state name for better error clarity
                $stateName = DB::table('states')->where('id', $stateId)->value('state_name');
                $errors[] = "Error: Attendance data does not match valid notification period for state '{$stateName}'.";
                }

                // Map category to correct database column
                $categoryKey = $categoryMapping[$category] ?? null;

                if ($validWagesData && $categoryKey && isset($validWagesData->{$categoryKey})) {
                $minWageValue = $validWagesData->{$categoryKey};
                } else {
                $minWageValue = 0; // Default if no category value is found
                }

                // Calculate daily wages by dividing by 26
                $minWageValueDaily = $minWageValue / 26;
                $empBasicWagesDaily = $empBasicWages / 26;

                // Compare daily wages
                if ($empBasicWagesDaily < $minWageValueDaily) {
                $errors[] = "Employee ID {$employeeId} has wages lower than required for category '{$category}'. Attendance Register EAGES_fIXED_INCLUDING_VDA Wages (Daily): {$empBasicWagesDaily}, Minimum Wages (Daily): {$minWageValueDaily}.";
                }

    
                    $comparisonResults[] = array_merge($row, ['status' => 'Valid']);
                } else {
                    $errors[] = "Employee ID {$employeeId} not found in the database.";
                }
            }
    
            // If there are errors, return without proceeding further
            if (!empty($errors)) {
                session()->flash('error', implode('<br>', $errors));
                return back();
            }
    
        // Save valid data to the database
        foreach ($comparisonResults as $result) {
            $payRegister = DB::table('pay_register')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->select('emp_company_table.employee_personal_id','emp_company_table.emp_comapny_job_id')
                ->where('emp_company_table.employee_id', $result['EMP_CODE'])
                ->first();
    
            if ($payRegister) {
                EaseComplianceLWFModel::create([
                    'employee_id' => $payRegister->emp_comapny_job_id,
                    'category' => $result['CATEGORY'],
                    'branch_entity_id' => $branchId,
                    'ease_compliance_date' => $ease_compliance_date,
                ]);
            } else {
                session()->flash('error', "Employee ID {$result['EMP_CODE']} not found in pay_register.");
            }
        }
    
        return back()->with('success', 'Data successfully uploaded.');
    }


}

