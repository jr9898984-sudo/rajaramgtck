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
use Illuminate\Support\Arr;
use App\Models\SubPayReg;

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

        // Query to filter employees
        $query = DB::table('pay_register as pg')
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pg.pay_reg_id')
            ->join('emp_company_table as ec', 'pg.employee_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->join('company_entity as ce', 'eb.company_entity_id', '=', 'ce.company_entity_id')
            ->join('company as c', 'ce.company_id', '=', 'c.company_id')
            ->join('states', 'eb.branch_state_id', '=', 'states.id')
            ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->join('employee_personal_details as epd', 'ej.employee_personal_id', '=', 'epd.emp_per_id')
            ->where('pg.is_active', 1)
            ->select(
                'spr.*',
                'pg.pay_reg_id',
                'pg.monthly_start_date',
                'pg.monthly_end_date',
                'ec.employee_id',
                'eb.branch_entity_id',
                'c.company_name',
                'ce.entity_name',
                'eb.branch_name',
                DB::raw("CONCAT(
                IFNULL(epd.first_name, ''), ' ',
                IFNULL(epd.middle_name, ''), ' ',
                IFNULL(epd.last_name, '')
            ) as full_name")
            );

        // Apply filters if provided
        if ($request->filled('month')) {
            $query->whereRaw("DATE_FORMAT(pg.monthly_start_date, '%Y-%m') = ?", [$request->month]);
        }

        if ($request->filled('branch_entity_id')) {
            $query->where('eb.branch_entity_id', $request->branch_entity_id);
        }

        // Get and clean results
        $employees = $query->get();

        // Optionally trim all keys from SQL (if needed in future)
        $data['employees'] = collect($employees)->map(function ($emp) {
            $emp = (array) $emp;
            $clean = [];

            foreach ($emp as $key => $value) {
                $clean[trim($key)] = $value;
            }

            return (object) $clean;
        });

        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['statesandcitiesandzones'] = $this->GeographicEntityController->geographicEntities();
        $data['page'] = "PayRegister.pay_register_list";
        return view('admin-main-view')->with($data);
    }


    public function edit(Request $request)
    {
        $id = $request->query('pay_reg_id'); // Retrieve pay_reg_id from query string

        $query = PayRegister::where('pay_register.pay_reg_id', $id)
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
            ->join('emp_company_table', 'pay_register.employee_id', '=', 'emp_company_table.employee_personal_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->select(
                'pay_register.*',
                'spr.*',
                'emp_company_table.employee_id',
                'emp_company_table.employee_personal_id',
            )
            ->first();

        if ($query) {
            // Convert to array and remove unnecessary fields
            $payRegister = $query->toArray();

            // Fields to skip
            $skipFields = [
                'is_active',
                'created_at',
                'updated_at',
                'deleted_at'
            ];

            // Filter out the unwanted keys
            foreach ($skipFields as $field) {
                unset($payRegister[$field]);
            }

            $data['payRegister'] = $payRegister;
            $data['edit'] = true;
        } else {
            $data['payRegister'] = null;
            $data['edit'] = false;
        }
        $data['page'] = "PayRegister.pay_register_edit";
        return view('admin-main-view')->with($data);
    }


    public function update(Request $request)
    {
        $validated = $request->validate([
            'emp_details' => 'required|array',
        ]);

        $empData = $validated['emp_details'];

        // Extract IDs
        $payRegId = $empData['pay_reg_id'] ?? null;
        $subpayRegId = $empData['id'] ?? null;

        if (!$payRegId) {
            return back()->with('error', 'Missing Pay Register ID.');
        }

        // ✅ Map employee_personal_id to employee_id
        if (isset($empData['employee_personal_id'])) {
            $empData['employee_id'] = $empData['employee_personal_id'];
            unset($empData['employee_personal_id']); // Optional: remove it to avoid confusion
        }
        // ✅ Update PayRegister
        $payRegister = PayRegister::find($payRegId);
        if (!$payRegister) {
            return back()->with('error', "PayRegister not found for ID: $payRegId");
        }

        $payRegColumns = (new PayRegister())->getFillable();
        $payRegister->update(Arr::only($empData, $payRegColumns));

        // ✅ Update SubPayReg
        $subPayReg = SubPayReg::find($subpayRegId);
        if ($subPayReg) {
            $subPayReg->update(Arr::only($empData, (new SubPayReg())->getFillable()));
        }

        return redirect()->route('salary.showPayRegForm')
            ->with('success', 'Pay register details updated successfully!');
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
        if (empty($dateRange) || count($dateParts = explode(' - ', str_replace(' to ', ' - ', $dateRange))) !== 2)
            return back()->with('error', 'Invalid or empty date range. Please use the format "dd-mm-yyyy - dd-mm-yyyy".');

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
        if (!$request->hasFile('file'))
            return back()->with('error', 'No file selected.');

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
        if (!$contentRegister)
            return back()->with('error', 'Sample Format Data Not There');

        // Validate header format by comparing with stored header details
        if ($mismatchedColumns = array_diff($headers, array_keys(json_decode($contentRegister->header_details, true)[0] ?? [])))
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));

        // Ensure the "BRANCH_CODE" column exists in the file
        if (($branchPrefixColumnIndex = array_search('BRANCH_CODE', $headers)) === false)
            return back()->with('error', 'Branch Prefix column not found in Excel file.');

        // Validate the branch prefix value
        if (empty($branchPrefixExcel = trim($sheet[1][$branchPrefixColumnIndex] ?? '')))
            return back()->with('error', 'Branch Prefix value is missing in Excel file.');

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
        foreach ($missingEmployees as $missingEmployeeId) {
            $comparisonResults[] = ['E_CODE' => $missingEmployeeId, 'status' => 'MissingEmployee'];
        }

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
                        $row['employee_personal_id'] = $employees[$employeeId]->employee_personal_id;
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
                'employee_id' => $comparisonResults[$key]['employee_personal_id'] ?? null,
                'emp_details' => json_encode(array_diff_key($r, array_flip(['status', 'E_CODE', 'NAME_OF_THE_EMPLOYEE', 'employee_personal_id']))),
                'monthly_start_date' => $starting_date ?? null,
                'monthly_end_date' => $ending_date ?? null,
                'branch_entity_id' => $branchEntityId ?? null
            ]), $matchedResults, array_keys($matchedResults));

            if (!$created)
                return back()->with('error', 'Data not uploaded.');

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
                    'danger' => 'But we found some missed, duplicate, and mismatched employees.'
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
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pg.pay_reg_id')
            ->join('emp_company_table as ec', 'pg.employee_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->where('pg.pay_reg_id', $payRegId)
            ->where('pg.is_active', 1)
            ->select(
                'spr.*',
                'pg.pay_reg_id',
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
