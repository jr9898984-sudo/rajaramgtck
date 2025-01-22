<?php

namespace App\Http\Controllers;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Exports\PersonalandJobSampleExcel;
use Illuminate\Support\Facades\DB;
use App\Models\ContentRegister;


class EmployeesUploadController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    public function uploadEmployeeFile(Request $request)
{
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
    // Validate the request
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
    ]);
    
    // Extract company, entity, and branch from the form
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');
    
    // Check if the file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }
    
    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $extension = $file->getClientOriginalExtension();
    
    // Store the uploaded file
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $file);
    $sheet = $rows[0] ?? []; // Assuming single sheet

    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with('error', 'The file must contain a header row and at least one data row.');
    }
    
    // Extract headers (First row)
    $headers = array_map('trim', $sheet[1]);

    // Check the Content Register for the expected headers
    $ContentRegister = ContentRegister::where('page_name', 'employee-details')
        ->where('is_active', '1')
        ->first();
    if (!$ContentRegister) {
        return back()->with('error', 'Content register not found or inactive for the page "employee-details".');
    }

    // Convert the Content Register model to an array
    $expectedHeaders = array_map('trim', explode(',', $ContentRegister->expected_headers)); // Assuming it's stored as a CSV of expected headers
    
   

    // Process each row in the sheet starting from the second row (index 1)
    foreach (array_slice($sheet, 2) as $row) {
        $rowData = array_combine($headers, $row);  // Combining header with row data

        // Step 1: Process employee personal details
        $emp_personal_details = [
            'title' => $rowData['TITLE'],
            'first_name' => $rowData['FIRST_NAME'],
            'middle_name' => $rowData['MIDDLE_NAME'],
            'last_name' => $rowData['LAST_NAME'],
            'date_of_birth' => $rowData['DATE_OF_BIRTH'],
            'place_of_birth' => $rowData['PLACE_OF_BIRTH'],
            'gender' => $rowData['GENDER'],
            'father_name' => $rowData['FATHER_NAME'],
            'mother_name' => $rowData['MOTHER_NAME'],
            'marital_status' => $rowData['MARITAL_STATUS'],
            'nationality' => $rowData['NATIONALITY'],
            'blood_group' => $rowData['BLOOD_GROUP'],
            'physical_handicapped' => $rowData['PHYSICALLY_HANDICAPPED'],
            'religion' => $rowData['RELIGION'],
        ];
        // Check if the personal record exists and update or insert
        DB::table('employee_personal_details')->insert($emp_personal_details);

        // Get the newly inserted employee personal ID
        $emp_personal_id = DB::getPdo()->lastInsertId(); // Get the last inserted ID
        // Step 2: Process employee company table data after personal details are saved
        $emp_company_table = [
            'employee_id' => $rowData['EMPLOYEE_ID'],
            'employee_personal_id' => $emp_personal_id, // Use the personal ID here
            'company_id' => $companyId,
            'company_entity_id' => $entityId,
            'company_branch_id' => $branchId,
        ];

        // Check if the record exists and update or insert
        $emp_company_tableID = DB::table('emp_company_table')
            ->where('employee_personal_id', $emp_company_table['employee_personal_id'])
            ->where('employee_id', $emp_company_table['employee_id'])
            ->first();
        if ($emp_company_tableID) {
            // Update existing record
            DB::table('emp_company_table')
                ->where('emp_comapny_job_id', $emp_company_tableID->emp_comapny_job_id)
                ->update($emp_company_table);

            $SavedDataCompany = $emp_company_tableID->emp_comapny_job_id;
        } else {
            // Insert new record
            $SavedDataCompany = DB::table('emp_company_table')->insertGetId($emp_company_table);
        }
        $departmentId = DB::table('department')
        ->where('department_name', $rowData['DEPARTMENT'])
        ->value('department_id'); // Replace 'name' and 'id' with your actual column names in the departments table

        $designationId = DB::table('designation')
        ->where('designation_name', $rowData['DESIGNATION'])
        ->value('designation_id');
        // Step 3: Insert or update job and department-related data
        $emp_jobs_dept_detail = [
            'emp_comapny_job_id' => $SavedDataCompany,
            'employee_personal_id' => $emp_personal_id,
            'department' => $departmentId,
            'grade' => $rowData['GRADE'],
            'band' => $rowData['BAND'],
            'designation' => $designationId,
            'business_unit' => $rowData['BUSSINESS_UNIT'],
            'reporting_manager_name' => $rowData['REPORTING_MANAGER_NAME'],
            'employment_type' => $rowData['EMPLOYMENT_TYPE'],
            'entity_date_of_joining' => $rowData['ENTIY_DATE_OF_JOINING'],
            'group_date_of_joining' => $rowData['GROUP_DATE_OF_JOINING'],
            'position_start_date' => $rowData['POSITION_START_DATE'],
            'position_end_date' => $rowData['POSITION_END_DATE'],
        ];

        // Update or insert job and department data
        DB::table('emp_jobs_dept_detail')->updateOrInsert(
            ['emp_comapny_job_id' => $SavedDataCompany],
            $emp_jobs_dept_detail
        );
        // Fetch IDs for working_state, working_city, and working_zone
        $workingStateId = DB::table('states')
        ->where('state_name', $rowData['WORKING_STATE'])
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your states table

        $workingCityId = DB::table('cityes')
        ->where('city_name', $rowData['WORKING_CITY'])
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your cities table

        $workingZoneId = DB::table('zones')
        ->where('zone_name', $rowData['WORKINF_ZONE'])
        ->value('id');
        $statutoryStateId = DB::table('states')
        ->where('state_name', $rowData['WORKING_STATE'])
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your states table

        $statutoryCityId = DB::table('cityes')
        ->where('city_name', $rowData['WORKING_CITY'])
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your cities table

        $statutoryZoneId = DB::table('zones')
        ->where('zone_name', $rowData['WORKINF_ZONE'])
        ->value('id');
        // Step 4: Insert or update work location data
        $emp_work_location = [
            'emp_comapny_job_id' => $SavedDataCompany,
            'employee_personal_id' => $emp_personal_id,
            'working_location_code' => $rowData['WORKING _LOCATION_CODE'],
            'working_location_name' => $rowData['WORKING_LOCATION_NAME'],
            'working_state' => $workingStateId,
            'working_city' => $workingCityId ,
            'working_zone' => $workingZoneId,
            'statutory_location_code' => $rowData['STATUATORY_LOCATION_CODE'],
            'statutory_location_name' => $rowData['STATUATORY_LOACTION_NAME'],
            'statutory_state' => $statutoryStateId,
            'statutory_city' => $statutoryCityId ,
            'statutory_zone' => $statutoryZoneId,
        ];

        // Update or insert work location data
        DB::table('emp_work_location')->updateOrInsert(
            ['emp_comapny_job_id' => $SavedDataCompany],
            $emp_work_location
        );
    }
    
    // Return success message after processing all rows
    return back()->with('success', 'Employee data imported successfully.');
}


            public function PersonalandJobSampleExcel()
    {
        return Excel::download(new PersonalandJobSampleExcel, 'sample_Personal_Job_format.xlsx');
    }
        } 
        




