<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\AccidentRegister;
use Illuminate\Support\Facades\DB;
use App\Models\StateWiseAllForms;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ContentRegister;
use Illuminate\Support\Facades\Log;
use \PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\MismatchedEmployeeExport;
use App\Exports\AccidentDataSampleExcel;

use App\Http\Controllers\UploadNotificationController;
use App\Http\Controllers\S3FileUploadController;


use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Models\User;
use App\Exports\UnmatchedEmployeesExport;

use App\Mail\GenericUploadNotificationMail;

class AccidentController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(
        CompanyHierarchyController $CompanyHierarchyController,
        S3FileUploadController $S3FileUploadController,
    ) {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;
    }

    public function index(Request $request)
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "accidentRegister.accident_register_list";
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $branchId = $request->input('branch');
        $query = AccidentRegister::with(['company', 'companyEntity', 'branchEntity'])
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'accident_register.branch_entity_id') // Correct join with company_branch
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'accident_register.employee_id') // Join emp_company_table
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details

            ->where('accident_register.is_active', 1)
            ->select(
                'accident_register.*',
                'employee_personal_details.first_name',
                'employee_personal_details.middle_name',
                'employee_personal_details.last_name',
                'emp_company_table.employee_id',
                'states.state_name',
                'company_branch.branch_prefix'
            ); // Select employee name along with suspension data
        if ($branchId) {
            $query->where('company_branch.branch_entity_id', $branchId);
        }

        $data['accident'] = $query->get();
        $data['modelPopFiles'] = [
            'accidentRegister.accident_upload_modal_popup'
        ];


        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $accident_id = $request->query('accident_id');
        if ($accident_id) {
            $query = AccidentRegister::with(['company', 'companyEntity', 'branchEntity'])
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'accident_register.branch_entity_id') // Correct join with company_branch
                ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'accident_register.employee_id') // Join emp_company_table
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
                ->where('accident_register.accident_id', $accident_id)
                ->where('accident_register.is_active', 1)
                ->select(
                    'accident_register.*',
                    'employee_personal_details.first_name',
                    'employee_personal_details.middle_name',
                    'employee_personal_details.last_name',
                    'emp_company_table.employee_id',
                    'states.state_name',
                    'company_branch.branch_prefix',
                    'employee_personal_details.emp_per_id',

                );
            $data['accident'] = $query->first();
            $data['edit'] = true;
        } else {

            $data['edit'] = false;

        }
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "accidentRegister.add_accident_details";
        return view('admin-main-view')->with($data);
    }

    public function generateTablePdf()
    {
        // Sample data to populate the table
        $data['page'] = "PDFformat1.accident_register";

        // Load the Blade view and pass the data to it
        $pdf = Pdf::loadView('PDFformat1.accident_register', compact('data'))->setPaper('a3', 'landscape');
        return $pdf->stream('table11.pdf');

        // Return the generated PDF to the browser
        return $pdf->stream('table11.pdf'); // Use ->download('table.pdf') to force download
    }


    public function storeOrUpdate(Request $request, $id = null)
    {

        // Validate input data
        $validated = $request->merge([
            'company_id' => $request->input('company'),
            'company_entity_id' => $request->input('entity'),
            'branch_entity_id' => $request->input('branch'),
        ])->validate([
                    'company_id' => 'required',
                    'company_entity_id' => 'required',
                    'branch_entity_id' => 'required',
                    'branch_code' => 'required|string',
                    'employee_id' => 'required|exists:employee_personal_details,emp_per_id',
                    'date_of_notice' => 'required|date',
                    'time_of_notice' => 'nullable',
                    'insurance_no' => 'nullable|string',
                    'cause_of_injury' => 'nullable|string',
                    'nature_of_injury' => 'nullable|string',
                    'date_of_injury' => 'nullable|date',
                    'time_of_injury' => 'nullable',
                    'place_of_injury' => 'nullable|string',
                    'activity_at_time_of_accident' => 'nullable|string',
                    'person_giving_notice' => 'nullable|string',
                    'person_entry_in_accident_book' => 'nullable|string',
                    'witness_one' => 'nullable|string',
                    'witness_two' => 'nullable|string',
                    'remarks' => 'nullable|string',
                ]);

        // Check if branch has more than 10 employees
        $employeeCount = DB::table('emp_company_table')
            ->where('company_branch_id', $validated['branch_entity_id'])
            ->count();

        // Fetch the LIN number for the company entity
        $esicNumber = DB::table('company_entity')
            ->where('company_entity_id', $validated['company_entity_id'])
            ->value('esic_number');

        // If the branch has more than 10 employees but no LIN number, return an error
        if ($employeeCount > 10 && empty($esicNumber)) {
            return back()->withErrors(['error' => 'The company has more than 10 employees but does not have a ESIC number. ESI Accident Register cannot be submitted.']);
        }

        // If the branch has less than 10 employees and the form is being submitted, return an error
        if ($employeeCount < 10) {
            return back()->withErrors(['error' => 'This company has less than 10 employees and is not applicable for the ESI Accident Form.']);
        }

        if (!empty($validated['date_of_notice'])) {
            $noticeDate = Carbon::parse($validated['date_of_notice']);
            $month = $noticeDate->month;
            $year = $noticeDate->year;

            // dd($validated['employee_id'], $month, $year);
                $salary = DB::table('monthly_attendance_records as mar')
                    ->where('mar.employee_id', $validated['employee_id'])
                    ->whereYear('mar.monthly_start_date', $year)
                    ->whereMonth('mar.monthly_start_date', $month)
                    ->value('mar.eages_fixed_including_vda'); 
                if (is_null($salary)) {
                    return back()->withErrors([
                        'error' => 'No monthly attendance record found for the selected notice date.'
                    ]);
                }

                if ($salary >= 21000) {
                    return back()->withErrors([
                        'error' => 'This employee is not eligible for the ESI Accident Register as their fixed wages including VDA is ₹' . $salary . '.'
                    ]);
                }

        }
        // Create or update the accident register entry
        if ($id) {
            $report = AccidentRegister::findOrFail($id);
            $report->update($validated);
            $message = 'Accident Register updated successfully!';
        } else {
            AccidentRegister::create($validated);
            $message = 'Accident Register created successfully!';
        }

        return redirect()->route('accident-report.index')->with('success', $message);
    }
    public function destroy($accident)
    {
        try {
            // Find the leave policy by ID
            $accident = AccidentRegister::findOrFail($accident);

            // Check if the policy is already inactive
            if ($accident->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('accident-report.index')->with('success', 'The Accident Register is already inactive.');
            }

            // Mark the leave policy as inactive
            $accident->is_active = 0;
            $accident->save();

            // Redirect to the leave policies index with a success message
            return redirect()->route('accident-report.index')->with('success', 'The Accident Register record has been deactivated successfully.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('accident-report.index')->with('error', 'Accident Register record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('accident-report.index')->with('error', 'Accident Register error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('accident-report.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }


    public function accidentRegisterData(Request $request)
    {
        // Fetch company and state hierarchy
        $companies = $this->CompanyHierarchyController->getCompanyHierarchy();
        $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        // Retrieve inputs from request
        $companySelect = $request->input('company');
        $entitySelect = $request->input('entity');
        $branchSelect = $request->input('branch');
        $monthYear = $request->input('month');

        // Default to current month/year
        $currentMonthYear = $monthYear ?? now()->format('Y-m');
        $parsedDate = Carbon::createFromFormat('Y-m', $currentMonthYear);
        $currentMonth = $parsedDate->month;
        $currentYear = $parsedDate->year;

        // Base query
        $query = DB::table('company_branch as cb')
            ->leftJoin('emp_company_table as ec', 'cb.branch_entity_id', '=', 'ec.company_branch_id')
            ->leftJoin('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->join('monthly_attendance_records as mar', 'mar.employee_id', '=', 'ec.employee_personal_id')
            ->join('company as c', 'c.company_id', '=', 'cb.company_id')
            ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
            ->leftJoin('pdf_registrations as pg', function ($join) {
                $join->on('pg.branch_id', '=', 'cb.branch_entity_id')
                    ->whereRaw("DATE_FORMAT(pg.formdate, '%Y-%m') = DATE_FORMAT(mar.monthly_start_date, '%Y-%m')")
                    ->where('pg.formtype', 'accident')
                    ->where('pg.is_active', 1);
            })
            ->select(
                'sta.state_name',
                'sta.id as state_id',
                'cb.branch_entity_id',
                'c.company_name',
                'cb.branch_name',
                'cb.branch_prefix',
                'mar.monthly_start_date',
                DB::raw('COUNT(ep.emp_per_id) as employee_count'),
                'pg.registered_url',
                'pg.update_record_date',
                'pg.insert_record_date'
            )
            ->groupBy(
                'mar.monthly_start_date',
                'cb.branch_entity_id',
                'cb.branch_prefix',
                'sta.id'
            )
            ->orderBy('mar.monthly_start_date', 'desc')
            ->havingRaw('COUNT(ep.emp_per_id) > 10');

        // Apply branch filter if provided
        if ($branchSelect) {
            $query->where('cb.branch_entity_id', $branchSelect);
        }

        $queryResult = $query->get();

        // Collect unique state IDs
        $stateIds = $queryResult->pluck('state_id')->unique();

        // Fetch state-wise forms
        $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
            ->where('form_prefix', 'LIKE', '%__AC%')
            ->select('state_id', 'form_prefix', 'form_name')
            ->get()
            ->groupBy('state_id');

        // Group and map results
        $detailsData = $queryResult->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms) {
            $stateForms = $stateWiseForms[$stateId] ?? collect();
            $firstForm = $stateForms->first();

            return [
                'state_id' => $stateId,
                'state_name' => $branches->first()->state_name,
                'branches' => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($firstForm) {
                    return $branchData->map(function ($workmen) use ($firstForm) {
                        $allowRegisteredUrl = is_null($workmen->insert_record_date) && is_null($workmen->update_record_date);

                        return [
                            'form_prefix' => optional($firstForm)->form_prefix,
                            'form_name' => optional($firstForm)->form_name,
                            'branch_entity_id' => $workmen->branch_entity_id,
                            'branch_name' => $workmen->branch_name,
                            'company_name' => $workmen->company_name,
                            'branch_prefix' => $workmen->branch_prefix,
                            'state_id' => $workmen->state_id,
                            'state_name' => $workmen->state_name,
                            'monthly_start_date' => $workmen->monthly_start_date,
                            'registered_url' => $allowRegisteredUrl
                                ? ltrim(parse_url($workmen->registered_url, PHP_URL_PATH), '/')
                                : null,
                        ];
                    })->filter(fn($data) => !empty($data['form_prefix']));
                })->filter(fn($branch) => $branch->isNotEmpty()),
            ];
        })->filter(fn($state) => $state['branches']->isNotEmpty());

        // Prepare data for view
        $data = [
            'StatesData' => $StatesData,
            'detailsData' => $detailsData,
            'companies' => $companies,
            'page' => "accidentRegister.accident_register_pdf_generation",
        ];

        return view('admin-main-view')->with($data);
    }
        public function accidentData($branchSelect, $monthYear)
        {
            // -----------------------------------------
            // MAIN RESULT QUERY
       $result = AccidentRegister::with(['company', 'companyEntity', 'branchEntity'])
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'accident_register.branch_entity_id')
                ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
                ->join('emp_company_table as ect', 'ect.employee_personal_id', '=', 'accident_register.employee_id')
                ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ect.employee_personal_id')
                ->leftJoin('monthly_attendance_records as mar', 'mar.employee_id', '=', 'ect.employee_personal_id')
                ->leftJoin('emp_jobs_dept_detail as ej', 'ect.employee_personal_id', '=', 'ej.employee_personal_id')
                ->leftJoin('address_details as ad', 'ad.emp_personal_details_id', '=', 'ect.employee_personal_id')
                ->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')
                ->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')
                ->join('company as com', 'com.company_id', '=', 'cb.company_id')
                ->join('company_entity as ce', 'ce.company_entity_id', '=', 'cb.company_entity_id')

                ->where('accident_register.branch_entity_id', $branchSelect)
                ->whereRaw("DATE_FORMAT(accident_register.date_of_notice, '%Y-%m') = ?", [$monthYear])

                // ESI eligibility: salary < 21000
                ->whereRaw("CAST(mar.EAGES_FIXED_INCLUDING_VDA AS UNSIGNED) < 21000")

                ->where('accident_register.is_active', 1)

                ->select(
                    'cb.branch_name',
                    'cb.branch_prefix',
                    'ce.esic_number as esi_code',
                    'com.company_name',
                    'sta.state_name',
                    'cb.branch_address',
                    'cb.location_code',
                    'sta.id as state_id',
                    'accident_register.*',

                    DB::raw("CONCAT(
                        IFNULL(epd.first_name, ''), ' ',
                        IFNULL(epd.middle_name, ''), ' ',
                        IFNULL(epd.last_name, '')
                    ) as fullname"),

                    'epd.gender',
                    'epd.date_of_birth',
                    'ej.shift_start_time',
                    'ej.shift_end_time',
                    'ed.department_name',
                    'des.designation_name',
                    'ect.employee_id',
                    'ad.current_address_line1',
                    'ad.current_zip_code',
                    'mar.EAGES_FIXED_INCLUDING_VDA',

                    DB::raw("TIMESTAMPDIFF(YEAR, epd.date_of_birth, CURDATE()) as age")
                )
                ->get();


            // -----------------------------------------
            // IF RESULT EXISTS → RETURN AS NORMAL ARRAY
            // -----------------------------------------
            if (!$result->isEmpty()) {
                return $result->toArray();   // Clean array output
            }

            // -----------------------------------------
            // FALLBACK IF NO DATA FOUND FOR MONTH
            // -----------------------------------------
            $branchDetails = DB::table('company_branch as cb')
                ->join('company_entity as ce', 'ce.company_entity_id', '=', 'cb.company_entity_id')
                ->join('company as com', 'com.company_id', '=', 'ce.company_id')
                ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
                ->where('cb.branch_entity_id', $branchSelect)
                ->select(
                    'cb.branch_name',
                    'cb.branch_prefix',
                    'ce.esic_number as esi_code',
                    'com.company_name',
                    'sta.state_name',
                    'cb.branch_address',
                    'cb.location_code',
                    'sta.id as state_id'
                )
                ->first();
            if ($branchDetails) {
                return [
                    array_merge((array) $branchDetails, [
                        'fullname' => null,
                        'gender' => null,
                        'age' => null,
                        'time_of_notice' => null,
                        'shift_start_time' => null,
                        'shift_end_time' => null,
                        'date_of_notice' => null,
                        'department_name' => null,
                        'designation_name' => null,
                        'cause_of_injury' => null,
                        'nature_of_injury' => null,
                        'time_of_injury' => null,
                        'date_of_injury' => null,
                        'place_of_injury' => null,
                        'activity_at_time_of_accident' => null,
                        'person_giving_notice' => null,
                        'person_entry_in_accident_book' => null,
                        'witness_one' => null,
                        'witness_two' => null,
                        'remarks' => null,
                    ])
                ];
            }

            // -----------------------------------------
            // DEFAULT EMPTY ARRAY
            // -----------------------------------------
            return [];
        }


   public function generateAccidentRegister($branchId, $month, $prefix)
{
    $detailsData = $this->accidentData($branchId, $month);
    if (empty($detailsData)) {
        return back()->withErrors(['error' => 'No form data available for the given parameters.']);
    }

    $data = $detailsData[0];

    if (!isset($data['state_id'])) {
        return back()->withErrors(['error' => 'Invalid data received.']);
    }

    $stwa = StateWiseAllForms::where('state_id', $data['state_id'])
        ->where('form_prefix', $prefix)
        ->where('is_active', 1)
        ->first();
    if (!$stwa) {
        return back()->withErrors(['error' => 'No active forms found for this state.']);
    }

    $pdfViewName = "{$stwa->directory_name}.{$stwa->html_form_name}";

    $detailsData = collect($detailsData);

    if ($detailsData->isEmpty()) {
        return back()->withErrors(['error' => 'No records found for the given date range.']);
    }

        $data = [
            'stwa' => $stwa,  // ← REMOVE SPACE
            'details' => $detailsData,
            'month' => Carbon::parse($month)->format('F'),
            'year' => Carbon::parse($month)->format('Y'),
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

    $pdf = PDF::loadView($pdfViewName, $data)->setPaper('a3', 'landscape');

    return $pdf->stream('pdf-generation.pdf');
}


    public function Processdfgenerateaccident(Request $request)
    {
        $branch_wise_downoload = $request->input('branch_wise_downoload', 0);

        $branchId = $request->branch_entity_id;
        $stateId  = $request->state_id;
        $startDate = $request->start_date;

        // Validation
        if (empty($branchId) || empty($stateId) || empty($startDate)) {
            return back()->withErrors(['error' => 'Branch, State, and Start Date are required.']);
        }

        // Extract year + month 
        $yearMonth = Carbon::parse($startDate)->format('Y-m');
        $month     = Carbon::parse($startDate)->format('n');   // 1-12 without zero
        $year      = Carbon::parse($startDate)->format('Y');

        // Get accident data
        $detailsData = $this->accidentData($branchId, $month);

        if (empty($detailsData)) {
            return back()->withErrors(['error' => 'No accident data found for this period.']);
        }

        // Get form details
        $form = $this->getFirstActiveAttendanceForm($stateId, "AC");
        if (!$form) {
            return back()->withErrors(['error' => 'No active accident form for this state.']);
        }

        $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

        // Prepare PDF data
        $data = [
            'stwa' => $form,  // ← REMOVE SPACE
            'details' => $detailsData,
            'month'   => Carbon::parse($startDate)->format('F'),  // Correct month name
            'year'    => $year,
        ];

        // Load PDF
        $pdfContent = PDF::loadView($pdfViewName, $data)
            ->setPaper('a3', 'landscape')
            ->output();

        $filename   = "{$year}_{$month}.pdf";
        $folderPath = "state/{$stateId}/{$branchId}/accident/";

        // Upload to S3
        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
            [
                'content'        => $pdfContent,
                'foldername'     => $folderPath,
                'fileName'       => $filename,
                'document_type'  => 'accident',
            ]
        ], 'AccidentForm', $branchId);


        if ((int) $branch_wise_downoload === 1) {
            return $uploadedFiles;
        }

        if (empty($uploadedFiles[0]['url'])) {
            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
        }

        $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');

        // Save or update DB record
        $fromDate = $startDate;

        $registrationData = [
            'branch_id'          => $branchId,
            'formtype'           => 'accident',
            'registered_url'     => $pdfPath,
            'state_id'           => $stateId,
            'formdate'           => $fromDate,
            'is_active'          => 1,
            'updated_at'         => now(),
            'update_record_date' => null,
            'insert_record_date' => null
        ];
        $existingPdf = DB::table('pdf_registrations')
            ->where('branch_id', $branchId)
            ->where('formtype', 'accident')
            ->whereDate('formdate', $fromDate)
            ->first();

        return $this->saveOrUpdatePdfRegistration($registrationData, $existingPdf, 'accident');

    }



    public function getFirstActiveAttendanceForm($stateId, $shortcode)
    {
        $form = StateWiseAllForms::where([
            ['state_id', '=', $stateId],
            ['is_active', '=', 1],
        ])
            ->where('form_prefix', 'LIKE', "%__$shortcode")
            ->first();

        return $form;
    }

    public function processUpload($filePath, $formData, $userId)
    {
        $fileName = basename($filePath); // gets "1754121447_AFPL.xlsx"

        // Build the real full path
        $fullPath = public_path('storage/new_common_uploads/' . $fileName);

        if (!file_exists($fullPath)) {
            throw new \Exception("File not found at: $fullPath");
        }

        $allSheetsData = Excel::toArray([], $fullPath);
        $data = collect($allSheetsData)->flatten(1)->toArray();

        $request = Request::create('', 'POST', [
            'file' => $data,
            'companySelect' => $formData['companySelect'],
            'entitySelect' => $formData['entitySelect'],
            'branchSelect' => $formData['branchSelect'],
            'date_range' => $formData['date_range'],
        ]);

        $companyId = $request->input('companySelect');
        $entityId = $request->input('entitySelect');
        $branchId = $request->input('branchSelect');
        $file = $request->input('file');

        $headers = array_filter(array_map('trim', $file[0]), fn($header) => $header !== '');

        $contentRegister = ContentRegister::where('page_name', 'accident-register')->where('is_active', 1)->first();
        if (!$contentRegister) {
            return back()->withErrors(['error' => 'Content register not found or inactive.']);
        }

        $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
        }


        $employees = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->where([
                ['ec.company_id', $companyId],
                ['ec.company_entity_id', $entityId],
                ['ec.company_branch_id', $branchId],
            ])
            ->select('ec.employee_personal_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name')
            ->get()
            ->keyBy('employee_id');

        if ($employees->isEmpty()) {
            return back()->with('error', 'No employees found for this branch.');
        }


        $branchCodeDb = optional(DB::table('company_branch')->where('branch_entity_id', $branchId)->first())->branch_prefix;
        $branchCodeColumnIndex = array_search('BRANCH_CODE', $headers);
        $branchCodeExcel = trim($file[1][$branchCodeColumnIndex] ?? '');

        if ($branchCodeDb && $branchCodeExcel !== $branchCodeDb) {
            return back()->withErrors(['error' => "Branch Code mismatch. Excel file contains '$branchCodeExcel', expected '$branchCodeDb'."]);
        }

        $formattedData = [];
        foreach (array_slice($file, 1) as $row) {
            $row = array_map(fn($val) => trim((string) $val), array_slice($row, 0, count($headers)));
            $formattedData[] = array_combine($headers, $row);
        }


        $filteredArray = array_filter($formattedData, fn($row) => collect($row)->filter()->isNotEmpty());

        $employeeCount = DB::table('emp_company_table')->where('company_branch_id', $branchId)->count();
        $esicNumber = DB::table('company_entity')->where('company_entity_id', $entityId)->value('esic_number');


        if ($employeeCount > 10 && empty($esicNumber)) {
            return back()->withErrors(['error' => 'The company has more than 10 employees but does not have an ESIC number. ESI Accident Register cannot be submitted.']);
        }

        if ($employeeCount < 10) {
            return back()->withErrors(['error' => 'This company has less than 10 employees and is not applicable for the ESI Accident Form.']);
        }

        $processedEmployeeIds = [];
        $duplicateEmployeeIds = [];
        $notFoundEmployees = [];
        $comparisonResults = [];

        foreach ($filteredArray as $rowData) {
            $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

            if ($employeeId) {
                if (in_array($employeeId, $processedEmployeeIds)) {
                    $duplicateEmployeeIds[] = $employeeId;
                    $comparisonResults[] = array_merge($rowData, ['status' => 'DuplicateEmployeeFound']);
                    continue;
                }

                $processedEmployeeIds[] = $employeeId;

                if (isset($employees[$employeeId])) {
                    $employee = $employees[$employeeId];
                    $empJobId = $employee->employee_personal_id ?? null;
                    $comparisonResults[] = array_merge($rowData, ['status' => 'EmployeeFound', 'employee_personal_id' => $empJobId]);
                } else {
                    $notFoundEmployees[] = $employeeId;
                    $comparisonResults[] = array_merge($rowData, ['status' => 'EmployeeNotFound']);
                }
            } else {
                $comparisonResults[] = array_merge($rowData, ['status' => 'MissingEmployeeID']);
            }
        }

        $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');
        $insertCount = 0;
        $updateCount = 0;

        foreach ($matchedResults as $row) {
            $empJobId = $row['employee_personal_id'];

            $accidentDetails = [
                'company_id' => $companyId,
                'company_entity_id' => $entityId,
                'branch_entity_id' => $branchId,
                'branch_code' => $row['BRANCH_CODE'],
                'employee_id' => $empJobId,
                'date_of_notice' => $this->formatExcelDate($row['DATE_OF_NOTICE']),
                'time_of_notice' => $this->formatExcelTime($row['TIME_OF_NOTICE']),
                'insurance_no' => $row['INSURANCE_NUMBER'],
                'cause_of_injury' => $row['CAUSE_OF_INJURY'],
                'date_of_injury' => $this->formatExcelDate($row['DATE_OF_INJURY']),
                'time_of_injury' => $this->formatExcelTime($row['TIME_OF_INJURY']),
                'nature_of_injury' => $row['NATURE_OF_INJURY'],
                'place_of_injury' => $row['PLACE_OF_INJURY'],
                'activity_at_time_of_accident' => $row['ACTIVITY_AT_THE_TIME_OF_ACCIDENT'],
                'person_giving_notice' => $row['THE_NAME_ADDRESS_AND_OCCUPATION_OF_PERSON_GIVING_NOTICE'],
                'person_entry_in_accident_book' => $row['THE_NAME_AND_OCCUPATION_OF_PERSON_ENTRY_TO_ACCIDENT_BOOK'],
                'witness_one' => $row['THE_NAME_ADDRESS_AND_OCCUPATION_OF_FIRST_WITNESSES'],
                'witness_two' => $row['THE_NAME_ADDRESS_AND_OCCUPATION_OF_SECOND_WITNESSES'],
                'remarks' => $row['REMARKS'],
                'is_active' => 1,
                'updated_at' => now(),
            ];

            // Check if a record exists
            $existing = DB::table('accident_register')->where('employee_id', $empJobId)->first();

            if ($existing) {
                // Update
                DB::table('accident_register')
                    ->where('employee_id', $empJobId)
                    ->update($accidentDetails);

                $updateCount++;
            } else {
                // Insert
                $accidentDetails['created_at'] = now();
                DB::table('accident_register')->insert($accidentDetails);
                $insertCount++;
            }
        }


        $notification = new UploadNotificationController();
        $notification->sendNotificationWithReport($comparisonResults, $insertCount, $updateCount, $userId, "Accident Register", $companyId, $entityId, $branchId);


    }


    private function formatExcelDate($value)
    {
        return is_numeric($value)
            ? Carbon::createFromDate(1899, 12, 30)->addDays((int) $value)->format('Y-m-d')
            : $value;
    }

    private function formatExcelTime($value)
    {
        return is_numeric($value)
            ? Carbon::createFromTime(0, 0)->addSeconds((floatval($value) * 86400))->format('H:i:s')
            : $value;
    }

    private function handleNotificationAndReport($comparisonResults, $insertCount, $updateCount, $userId)
    {
        $user = \App\Models\User::find($userId);
        $email = optional($user)->email;

        if (!$email)
            return;

        $filteredResults = array_filter(
            $comparisonResults,
            fn($r) =>
            in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployeeID'])
        );

        $hasUnmatched = !empty($filteredResults);
        $zipPath = null;

        if ($hasUnmatched) {
            $timestamp = now()->format('Ymd_His');
            $fileName = "unmatched_employees_{$timestamp}.xlsx";
            $zipFileName = "unmatched_employees_{$timestamp}.zip";
            $excelPath = storage_path("app/$fileName");
            $zipPath = storage_path("app/$zipFileName");

            // Step 1: Export unmatched to Excel
            $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
            foreach ($filteredResults as $index => $r) {
                $exportData[] = [$index + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
            }
            \Excel::store(new \App\Exports\UnmatchedEmployeesExport($exportData), $fileName, 'local');

            // Step 2: Create ZIP
            $zip = new \ZipArchive;
            if ($zip->open($zipPath, \ZipArchive::CREATE) === TRUE) {
                if (file_exists($excelPath)) {
                    $zip->addFile($excelPath, $fileName);
                }

                // Attach unmatched folder
                $folderPath = storage_path('app/docs/unmatched');
                if (is_dir($folderPath)) {
                    $files = new \RecursiveIteratorIterator(
                        new \RecursiveDirectoryIterator($folderPath),
                        \RecursiveIteratorIterator::LEAVES_ONLY
                    );

                    foreach ($files as $file) {
                        if (!$file->isDir()) {
                            $filePath = $file->getRealPath();
                            $relativePath = 'docs/unmatched/' . substr($filePath, strlen($folderPath) + 1);
                            $zip->addFile($filePath, $relativePath);
                        }
                    }
                }

                $zip->close();
            }

            // Step 3: Delete the Excel file (ZIP already has it)
            if (file_exists($excelPath)) {
                unlink($excelPath);
            }
        }

        // Step 4: Compose and send email
        $subject = $hasUnmatched
            ? 'Upload Completed – Unmatched Records Found'
            : 'Upload Completed Successfully';

        $body = "Dear User,\n\n";
        $body .= "The upload process has completed successfully.\n";
        $body .= "Inserted Records: {$insertCount}\n";
        $body .= "Updated Records: {$updateCount}\n\n";

        if ($hasUnmatched && file_exists($zipPath)) {
            $body .= "Please find the attached ZIP file containing unmatched employee records and related documents.\n\n";
        } else {
            $body .= "No unmatched employee records were found.\n\n";
        }

        $body .= "Regards,\nYour Team";

        // Step 5: Send email (with or without attachment)
        Mail::to($email)->send(new \App\Mail\GenericUploadNotificationMail($subject, $body, $zipPath));
    }


    public function uploadAccidentFile(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companySelect' => 'required',
            'entitySelect' => 'required',
            'branchSelect' => 'required',
        ]);

        // Extract company, entity, and branch details
        $companyId = $request->input('companySelect');
        $entityId = $request->input('entitySelect');
        $branchId = $request->input('branchSelect');

        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }

        // Get the uploaded file and its details
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();

        // Store the uploaded file
        $filePath = $file->storeAs('uploads', $fileName, 'public');
        $fullPath = storage_path('app/public/uploads/' . $fileName);

        // Load the Excel file into an array
        $rows = Excel::toArray([], $file);
        $sheet = $rows[0] ?? []; // Assuming a single sheet

        // Validate sheet content
        if (count($sheet) < 2) {
            return back()->with(['error' => 'The file must contain a header row and at least one data row.']);
        }

        $headers = array_map('trim', $sheet[0]);

        // Fetch expected headers
        $contentRegister = ContentRegister::where('page_name', 'accident-register')->where('is_active', 1)->first();
        if (!$contentRegister) {
            return back()->withErrors(['error' => 'Content register not found or inactive.']);
        }

        $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
        }
        try {
            // Fetch employee details
            $employees = DB::table('emp_company_table as ec')
                ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
                ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
                ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
                ->where([
                    ['ec.company_id', $companyId],
                    ['ec.company_entity_id', $entityId],
                    ['ec.company_branch_id', $branchId],
                ])
                ->select('ec.employee_personal_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name')
                ->get()
                ->keyBy('employee_id');

            if ($employees->isEmpty()) {
                return back()->with('error', 'No employees found for this branch.');
            }
            // Get the branch code from the database
            $branchCodeDb = optional(DB::table('company_branch')->where('branch_entity_id', $branchId)->first())->branch_prefix;

            // Get the Branch Code from Excel
            $branchCodeColumnIndex = array_search('BRANCH_CODE', $headers);
            $branchCodeExcel = trim($sheet[1][$branchCodeColumnIndex] ?? '');

            // Check if the extracted branch code matches the database value
            if ($branchCodeDb && $branchCodeExcel !== $branchCodeDb) {
                return back()->withErrors(['error' => "Branch Code mismatch. Excel file contains '$branchCodeExcel', expected '$branchCodeDb'."]);
            }


            $processedEmployeeIds = [];
            $duplicateEmployeeIds = [];
            $notFoundEmployees = [];
            $comparisonResults = [];

            foreach (array_slice($sheet, 1) as $row) {
                if (count($headers) !== count($row)) {
                    return back()->withErrors(['error' => 'Column mismatch between headers and data rows.']);
                }
                $rowData = array_combine($headers, $row);
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

                if ($employeeId) {
                    if (in_array($employeeId, $processedEmployeeIds)) {
                        $duplicateEmployeeIds[] = $employeeId;
                        continue;
                    }
                    $processedEmployeeIds[] = $employeeId;
                }

                if ($employeeId && isset($employees[$employeeId])) {
                    $employee = $employees[$employeeId];
                    $status = 'EmployeeFound';
                    $comparisonResults[] = array_merge($rowData, ['employee_personal_id' => $employee->employee_personal_id, 'status' => $status]);
                } else {
                    $comparisonResults[] = array_merge($rowData, ['status' => 'EmployeeNotFound']);
                    $notFoundEmployees[] = $employeeId ?? 'Unknown';
                }
            }

            if (!empty($duplicateEmployeeIds) || !empty($notFoundEmployees)) {
                $combinedResults = array_merge(
                    array_map(fn($id) => ['EMPLOYEE_ID' => $id, 'status' => 'Duplicate'], $duplicateEmployeeIds),
                    array_map(fn($id) => ['EMPLOYEE_ID' => $id, 'status' => 'EmployeeNotFound'], $notFoundEmployees)
                );
                session()->flash('error', 'Duplicate or missing employees found.');
                return Excel::download(new MismatchedEmployeeExport($combinedResults), 'mismatched_employees.xlsx');
            }

            foreach (array_slice($sheet, 1) as $row) {
                $rowData = array_combine($headers, $row);
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

                if (!$employeeId || !isset($employees[$employeeId])) {
                    continue;
                }

                $accdent_details = [
                    'employee_id' => $employees[$employeeId]->employee_personal_id,
                    'company_id' => $companyId,
                    'company_entity_id' => $entityId,
                    'branch_entity_id' => $branchId,
                    'branch_code' => $rowData['BRANCH_CODE'],
                    'date_of_notice' => is_numeric($rowData['DATE_OF_NOTICE'])
                        ? Date::excelToDateTimeObject($rowData['DATE_OF_NOTICE'])->format('Y-m-d')
                        : $rowData['DATE_OF_NOTICE'],
                    'time_of_notice' => is_numeric($rowData['TIME_OF_NOTICE'])
                        ? Date::excelToDateTimeObject($rowData['TIME_OF_NOTICE'])->format('H:i:s')
                        : $rowData['TIME_OF_NOTICE'],
                    'insurance_no' => $rowData['INSURANCE_NUMBER'],
                    'cause_of_injury' => $rowData['CAUSE_OF_INJURY'],
                    'nature_of_injury' => $rowData['DATE_OF_INJURY'],
                    'date_of_injury' => is_numeric($rowData['DATE_OF_INJURY'])
                        ? Date::excelToDateTimeObject($rowData['DATE_OF_INJURY'])->format('Y-m-d')
                        : $rowData['DATE_OF_INJURY'],
                    'time_of_injury' => is_numeric($rowData['TIME_OF_INJURY'])
                        ? Date::excelToDateTimeObject($rowData['TIME_OF_INJURY'])->format('H:i:s')
                        : $rowData['TIME_OF_INJURY'],
                    'place_of_injury' => $rowData['PLACE_OF_INJURY'],
                    'activity_at_time_of_accident' => $rowData['ACTIVITY_AT_THE_TIME_OF_ACCIDENT'],
                    'person_giving_notice' => $rowData['THE_NAME_ADDRESS_AND_OCCUPATION_OF_PERSON_GIVING_NOTICE'],
                    'person_entry_in_accident_book' => $rowData['THE_NAME_AND_OCCUPATION_OF_PERSON_ENTRY_TO_ACCIDENT_BOOK'],
                    'witness_one' => $rowData['THE_NAME_ADDRESS_AND_OCCUPATION_OF_FIRST_WITNESSES'],
                    'witness_two' => $rowData['THE_NAME_ADDRESS_AND_OCCUPATION_OF_SECOND_WITNESSES'],
                    'remarks' => $rowData['REMARKS'],
                ];

                // Check if branch has more than 10 employees
                $employeeCount = DB::table('emp_company_table')
                    ->where('company_branch_id', $branchId)
                    ->count();

                // Fetch the LIN number for the company entity
                $esicNumber = DB::table('company_entity')
                    ->where('company_entity_id', $entityId)
                    ->value('esic_number');
                // If the branch has more than 10 employees but no LIN number, return an error
                if ($employeeCount > 10 && empty($esicNumber)) {
                    return back()->withErrors(['error' => 'The company has more than 10 employees but does not have a ESIC number. ESI Accident Register cannot be submitted.']);
                }

                // If the branch has less than 10 employees and the form is being submitted, return an error
                if ($employeeCount < 10) {
                    return back()->withErrors(['error' => 'This company has less than 10 employees and is not applicable for the ESI Accident Form.']);
                }

                if (!empty($validated['date_of_notice'])) {
                    $noticeDate = Carbon::parse($validated['date_of_notice']);
                    $month = $noticeDate->month;
                    $year = $noticeDate->year;

                    $salary = DB::table('pay_register')
                        ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
                        ->where('pay_register.employee_id', $validated['employee_id'])
                        ->whereYear('pay_register.pay_month', $year)
                        ->whereMonth('pay_register.pay_month', $month)
                        ->value('spr.EAGES_FIXED_INCLUDING_VDA');

                    if (is_null($salary)) {
                        return back()->withErrors(['error' => 'No payroll record found for the selected notice date.']);
                    }


                    if ($salary >= 21000) {
                        return back()->withErrors(['error' => 'This employee is not eligible for the ESI Accident Register as their EAGES_FIXED_INCLUDING_VDA is ₹' . $salary . '.']);
                    }
                }

                // Insert or update the record
                DB::table('accident_register')->insert(
                    $accdent_details
                );
            }

            return redirect()->back()->with('success', 'File uploaded and processed successfully.');

        } catch (\Exception $e) {
            Log::error('Error during processing: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function downloadAccidentFile()
    {
        return Excel::download(new AccidentDataSampleExcel, 'sample_accident_data_format.xlsx');
    }


public function saveOrUpdatePdfRegistration(array $registrationData, $existingPdf = null, $name = null)
{
    if ($existingPdf) {
        // Update
        $registrationData['update_record_date'] = Carbon::now()->format('Y-m-d');
        $registrationData['updated_at'] = now();

        DB::table('pdf_registrations')
            ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
            ->update($registrationData);

        $pdfRegistrationId = $existingPdf->pdf_registration_id;
    } else {
        // Insert
        $registrationData['insert_record_date'] = Carbon::now()->format('Y-m-d');
        $registrationData['created_at'] = now();

        $pdfRegistrationId = DB::table('pdf_registrations')
            ->insertGetId($registrationData);
    }

    // Fetch registered_url
    $storagePath = DB::table('pdf_registrations')
        ->where('pdf_registration_id', $pdfRegistrationId)
        ->value('registered_url');

    return [
        $name => $storagePath
    ];
}




}
