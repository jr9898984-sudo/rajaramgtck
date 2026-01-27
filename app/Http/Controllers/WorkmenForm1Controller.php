<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\StateWiseAllForms;
use App\Services\PdfRegistrationService;
use Carbon\CarbonPeriod;

class WorkmenForm1Controller extends Controller
{
    protected $CompanyHierarchyController;
    protected $GeographicEntityController;
    protected $S3FileUploadController;
    protected $PdfRegistrationService;
    public function __construct(
        GeographicEntityController $GeographicEntityController,
        CompanyHierarchyController $CompanyHierarchyController,
         S3FileUploadController $S3FileUploadController,
         PdfRegistrationService $PdfRegistrationService,

    ) {
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;
        $this->PdfRegistrationService = $PdfRegistrationService;


    }


    public function workmenRegisterData(Request $request)
{
    $companies  = $this->CompanyHierarchyController->getCompanyHierarchy();
    $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

    $branchSelect = $request->input('branch');
    $currentMonthYear = now()->format('Y-m');

    /* =========================
       BRANCH MASTER QUERY
    ========================== */
    $query = DB::table('company_branch as cb')
        ->join('company', 'company.company_id', '=', 'cb.company_id')
        ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
        ->whereRaw("DATE_FORMAT(cb.commencement_date, '%Y-%m') <= ?", [$currentMonthYear])
        ->selectRaw("
            sta.state_name,
            company.company_name,
            sta.id as state_id,
            cb.branch_entity_id as branch_id,
            cb.branch_entity_id as branch_entity_id,
            cb.branch_name,
            cb.branch_prefix,
            cb.commencement_date
        ")
        ->groupBy(
            'sta.state_name',
            'company.company_name',
            'sta.id',
            'cb.branch_entity_id',
            'cb.branch_name',
            'cb.branch_prefix',
            'cb.commencement_date'
        )
        ->orderBy('cb.branch_entity_id', 'desc');

    if ($branchSelect) {
        $query->where('cb.branch_entity_id', $branchSelect);
    }

    $branches = $query->get();

    if ($branches->isEmpty()) {
        return view('admin-main-view', [
            'StatesData'   => $StatesData,
            'detailsData' => collect(),
            'companies'   => $companies,
            'page'        => 'workmenForm1.workmen_pdf_list',
        ]);
    }

    $stateIds  = $branches->pluck('state_id')->unique();
    $branchIds = $branches->pluck('branch_id')->unique();

    /* =========================
       STATE WISE FORMS
    ========================== */
    $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
        ->where('form_prefix', 'LIKE', '%WM%')
        ->select('state_id', 'form_prefix', 'form_name')
        ->get()
        ->groupBy('state_id');

    /* =========================
       PDF REGISTRATIONS
    ========================== */
    $pdfRegistrations = DB::table('pdf_registrations')
        ->whereIn('state_id', $stateIds)
        ->whereIn('branch_id', $branchIds)
        ->where('formtype', 'workmen')
        ->where('is_active', 1)
        ->get()
        ->keyBy(function ($row) {
            return $row->branch_id . '_' .
                   $row->state_id  . '_' .
                   substr($row->formdate, 0, 7);
        });

    /* =========================
       FINAL MERGED DATA
    ========================== */
    $detailsData = $branches
        ->groupBy('state_id')
        ->map(function ($stateBranches, $stateId) use (
            $stateWiseForms,
            $pdfRegistrations
        ) {

            $stateForm = optional($stateWiseForms[$stateId] ?? collect())->first();

            return [
                'state_id'   => $stateId,
                'state_name' => $stateBranches->first()->state_name,

                'branches' => $stateBranches
                    ->groupBy('branch_id')
                    ->map(function ($branchRows) use (
                        $stateForm,
                        $pdfRegistrations
                    ) {

                        $firstRow = $branchRows->first();

                        $startMonth = Carbon::parse($firstRow->commencement_date)->startOfMonth();
                        $endMonth   = now()->startOfMonth();

                        $months = CarbonPeriod::create($startMonth, '1 month', $endMonth);

                        return collect($months)->map(function ($date) use (
                            $firstRow,
                            $stateForm,
                            $pdfRegistrations
                        ) {

                            $month = $date->format('Y-m');

                            $pdfKey = $firstRow->branch_id . '_' .
                                      $firstRow->state_id  . '_' .
                                      $month;

                            $pdfRow = $pdfRegistrations->get($pdfKey);

                            return [
                                'form_prefix' => optional($stateForm)->form_prefix,
                                'form_name'   => str_replace(
                                    'Granary',
                                    $firstRow->company_name,
                                    optional($stateForm)->form_name
                                ),

                                /* ✅ BOTH KEYS AVAILABLE */
                                'branch_id'        => $firstRow->branch_id,
                                'branch_entity_id'=> $firstRow->branch_entity_id,

                                'company_name'  => $firstRow->company_name,
                                'branch_name'   => $firstRow->branch_name,
                                'branch_prefix' => $firstRow->branch_prefix,

                                'state_id'   => $firstRow->state_id,
                                'state_name' => $firstRow->state_name,

                                'month'    => $month,
                                'fromdate' => $month . '-01',

                                /* ✅ PDF URL WORKS */
                                'registered_url' => ($pdfRow && !empty($pdfRow->registered_url))
                                    ? ltrim(
                                        parse_url($pdfRow->registered_url, PHP_URL_PATH)
                                          ?? $pdfRow->registered_url,
                                        '/'
                                      )
                                    : null,
                            ];
                        })->filter(fn ($v) => !empty($v['form_prefix']));
                    })
                    ->filter(fn ($b) => $b->isNotEmpty()),
            ];
        })
        ->filter(fn ($s) => $s['branches']->isNotEmpty());

    return view('admin-main-view', [
        'StatesData'   => $StatesData,
        'detailsData' => $detailsData,
        'companies'   => $companies,
        'page'        => 'workmenForm1.workmen_pdf_list',
    ]);
}


    public function workmenData($branchSelect, $monthYear, $stateid)
    {
        $currentMonthYear = $monthYear
            ? Carbon::createFromFormat('Y-m', $monthYear)->format('Y-m')
            : now()->format('Y-m'); // Get current year-month
        // Fetch employee-related data
        $result = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->join('company as com', 'com.company_id', '=', 'ec.company_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->leftJoin('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
            ->leftJoin('address_details', 'address_details.emp_personal_details_id', '=', 'ec.employee_personal_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
            ->leftJoin('employee_status as es', 'es.employee_id', '=', 'ec.employee_personal_id')
            ->where('ec.company_branch_id', $branchSelect)
            ->where('cb.branch_state_id', $stateid)
            ->where(function ($query) use ($currentMonthYear) {
                $query->whereNull('es.employee_status_date')
                    ->orWhere(DB::raw("DATE_FORMAT(es.employee_status_date, '%Y-%m')"), '>=', $currentMonthYear);
            })
            ->whereBetween(DB::raw("DATE_FORMAT(ej.entity_date_of_joining, '%Y-%m')"), ['1900-01', $currentMonthYear])
            ->select(
                DB::raw("CONCAT(
                    IFNULL(ep.first_name, ''), ' ',
                    IFNULL(ep.middle_name, ''), ' ',
                    IFNULL(ep.last_name, '')
                ) as fullname"),
                'ec.employee_id',
                'cb.branch_name',
                'cb.branch_prefix',
                'com.company_name',
                'sta.state_name',
                'cb.branch_address',
                'cb.location_code',
                'ej.entity_date_of_joining',
                DB::raw("CASE
                    WHEN ej.entity_date_of_joining IS NOT NULL
                        AND DATE_ADD(ej.entity_date_of_joining, INTERVAL 480 DAY) <= NOW()
                    THEN DATE_ADD(ej.entity_date_of_joining, INTERVAL 480 DAY)
                    ELSE NULL
                END as completion_480_days"),
                'sta.id',
                'designation.designation_name',
                'address_details.current_address_line1',
                'ej.employment_type',
                'es.employee_status_date'
            )
            ->groupBy('ec.employee_id')
            ->orderBy('ej.entity_date_of_joining', 'asc')
            ->get();
        // If no employees found, return only branch & company details
        if ($result->isEmpty()) {
            $branchDetails = DB::table('company_branch as cb')
                ->join('company as com', 'com.company_id', '=', 'cb.company_id')
                ->join('states as sta', 'cb.branch_state_id', '=', 'sta.id')
                ->where('cb.branch_entity_id', $branchSelect)
                ->select(
                    'cb.branch_name',
                    'cb.branch_prefix',
                    'com.company_name',
                    'sta.state_name',
                    'cb.branch_address',
                    'cb.location_code',
                    'sta.id'
                )
                ->first();

            if ($branchDetails) {
                return collect([
                    (object) array_merge((array) $branchDetails, [
                        'fullname' => 'NIL',
                        'employee_id' => 'NIL',
                        'entity_date_of_joining' => 'NIL',
                        'completion_480_days' => 'NIL',
                        'designation_name' => 'NIL',
                        'current_address_line1' => 'NIL',
                        'employment_type' => 'NIL',
                        'employee_status_date' => 'NIL',
                    ])
                ]);
            }
        }

        return $result;
    }




    public function generateWorkmen($prefix, $branchId, $month, $stateid)
    {
        // Fetch data based on form name
        $detailsData = $this->workmenData($branchId, $month, $stateid);
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No form data available for the given parameters.']);
        }

        $data = $detailsData->first();

        if (!isset($data->id)) {
            return back()->withErrors(['error' => 'Invalid data received.']);
        }

        // Fetch state-wise forms for the given state ID
        $stwa = StateWiseAllForms::where('state_id', $data->id)
            ->where('form_prefix', $prefix)
            ->where('is_active', 1)
            ->first();

        if (!$stwa) { // Check if no active form exists
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $pdfViewName = null;

        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;

        $pdfViewName = "{$directory_name}.{$form_name}";



        if (!$pdfViewName) {
            return back()->withErrors(['error' => 'No matching form found.']);
        }

        // Convert detailsData to collection if it's an array
        $detailsData = collect($detailsData);

        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No records found for the given date range.']);
        }

        // Prepare data for the PDF view
        $data = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        // Generate PDF using DomPDF
        $pdf = PDF::loadView($pdfViewName, $data)->setPaper('a4', 'landscape');

        // Return PDF as a stream
        return $pdf->stream('pdf-generation.pdf');


    }



    public function Processdfgenerateworkmen(Request $request)
    {
        $branch_wise_downoload = $request->input('branch_wise_downoload', 0); // default 0 if not passed

        $branchId = $request->branch_entity_id;
        $stateId = $request->state_id;
        $startDate = $request->input('start_date') ? ($request->month_year ?? $request->start_date) : null;
        // Validate input
        if (empty($branchId) || empty($stateId) ) {
            return back()->withErrors(['error' => 'Branch, State, and Start Date are required.']);
        }
        $dateObj = Carbon::parse($startDate);
        $year = $dateObj->year;
        $month = $dateObj->format('m');

        // Fetch data for Workmen form
        $detailsData = $this->workmenData($branchId, $startDate, $stateId);

        // Get the first active Workmen form for this state
        $form = $this->getFirstActiveAttendanceForm($stateId, "WM");
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

        // Generate PDF
        $pdfContent = PDF::loadView($pdfViewName, ['details' => $detailsData])
            ->setPaper('a4', 'landscape')
            ->output();

        $filename = "workmen_{$branchId}_{$year}_{$month}.pdf";
        $folderPath = "state_{$stateId}/entity_{$branchId}/workmen/";

        // Upload PDF to S3
        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
            [
                'content' => $pdfContent,
                'foldername' => $folderPath,
                'fileName' => $filename,
                'document_type' => 'workmen',
            ]
        ], 'WorkmenForm', $branchId);

        if ((int)$branch_wise_downoload === 1) {
                return $uploadedFiles;
        }else{

        if (empty($uploadedFiles[0]['url'])) {
            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
        }

        $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');

        // Insert/Update DB
        $fromDate = "{$year}-{$month}-00";
        $registrationData = [
            'branch_id' => $branchId,
            'formtype' => 'workmen',
            'registered_url' => $pdfPath,
            'state_id' => $stateId,
            'formdate' => $fromDate,
            'is_active' => 1,
            'updated_at' => now(),
            'update_record_date' => null,
            'insert_record_date' => null,
        ];

        $existingPdf = DB::table('pdf_registrations')
            ->where('branch_id', $branchId)
            ->where('formtype', 'workmen')
            ->whereDate('formdate', $fromDate)
            ->first();
        return $this->PdfRegistrationService->saveOrUpdatePdfRegistration($registrationData, $existingPdf,$registrationData['formtype'],'WM');

    }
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


}
