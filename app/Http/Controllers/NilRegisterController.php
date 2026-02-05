<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\StateWiseAllForms;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfReader\StreamReader;
use Illuminate\Support\Facades\Response;
use ZipArchive;
use Aws\S3\S3Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\EmpCompanyTable; 
use Carbon\CarbonPeriod;

class NilRegisterController extends Controller
{
    /**
     * Generate a PDF for a specific form using only company details
     *
     * @param int $stateId
     * @param int|null $branchId
     * @return \Illuminate\Http\Response
     */


    public function __construct(CompanyHierarchyController $CompanyHierarchyController, S3FileUploadController $S3FileUploadController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;

    }
        public function index(Request $request)
    {
        $stateId   = $request->query('state');
        $companyId = $request->query('company');
        $entityId  = $request->query('entity');
        $branchId  = $request->query('branch');

        // Get states and company hierarchy
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
        $data['companies']  = $this->CompanyHierarchyController->getCompanyHierarchy();

        // Define which states allow direct batch download
        $directDownloadStates = ['Haryana','Delhi']; // add more states if needed

        // 1. Fetch active branches with optional filters
       $branches = DB::table('company_branch as cb')
                    ->join('company_entity as ce', 'cb.company_entity_id', '=', 'ce.company_entity_id')
                    ->join('company as c', 'ce.company_id', '=', 'c.company_id')
                    ->join('states as s', 's.id', '=', 'cb.branch_state_id')
                    ->where('cb.is_active', 1)
                    ->whereNotNull('cb.registration_date')
                    ->whereIn('s.state_name', ['Karnataka', 'Haryana','Delhi','Tamil Nadu']) // only these 2 states
                    ->when($companyId, fn($q) => $q->where('c.company_id', $companyId))
                    ->when($entityId, fn($q) => $q->where('ce.company_entity_id', $entityId))
                    ->when($branchId, fn($q) => $q->where('cb.branch_entity_id', $branchId))
                    ->select('cb.*', 'ce.entity_name', 'c.company_name', 's.id as state_id', 's.state_name')
                    ->get();

        // 2. Fetch existing PDF registration
        $pdfRegistrations = DB::table('pdf_registrations')
            ->where('formtype', 'nill_generation')
            ->where('is_active', 1)
            ->get()
            ->groupBy(fn($item) => $item->branch_id . '-' . substr($item->formdate, 0, 7));

        // 3. Last completed month
        $lastCompletedMonth = Carbon::now()->subMonth()->startOfMonth();

        // 4. Generate months & URLs
        $monthWiseBranches = $branches->flatMap(function ($branch) use ($lastCompletedMonth, $pdfRegistrations, $directDownloadStates) {

            $start = Carbon::parse($branch->registration_date)->startOfMonth();
            $months = [];

            // Flag to check direct download
            $isDirectDownload = in_array($branch->state_name, $directDownloadStates);

            while ($start <= $lastCompletedMonth) {

                $key = $branch->branch_entity_id . '-' . $start->format('Y-m');

                // If state allows direct download → ignore whether PDF exists
                $registeredUrls = $isDirectDownload
                    ? [] // always empty → direct download button will be shown
                    : (isset($pdfRegistrations[$key]) ? $pdfRegistrations[$key]->pluck('registered_url')->toArray() : []);

                $copy = (object) array_merge((array) $branch, [
                    'year'           => $start->year,
                    'month'          => $start->month,
                    'month_name'     => $start->format('F'),
                    'display_month'  => $start->format('M, Y'),
                    'registered_urls'=> $registeredUrls,
                    'direct_download'=> $isDirectDownload, // used in Blade
                ]);

                $months[] = $copy;
                $start->addMonth();
            }

            return $months;
        });

        // 5. Group by state
        $data['states'] = $monthWiseBranches->groupBy('state_id')->map(fn($branches) => [
            'state_name' => $branches->first()->state_name,
            'branches'   => $branches->map(fn($b) => (array) $b)->values()->toArray()
        ])->toArray();

        $data['page'] = "NillGeneration.nil_generation_pdf_list";

        // Debug
        // dd($data['states']); // optional

        return view('admin-main-view', $data);
    }


    public function generateAttendancePdf($stateId, $branchId, $month, $year)
    {

        $companyData = collect($this->getCompanyData($stateId, $branchId))
            ->map(fn($item) => tap($item, fn($i) => $i->monthly_start_date = \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d')));

        $form = $this->getFirstActiveForm($stateId, 'AR');

        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $dates = array_map(fn($d) => $d->format('Y-m-d'), iterator_to_array(\Carbon\CarbonPeriod::create(\Carbon\Carbon::create($year, $month, 1), \Carbon\Carbon::create($year, $month, 1)->endOfMonth())));


        // Prepare data for PDF
        $data = [
            'details' => $companyData,
            'dates' => $dates,
        ];

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)
            ->setPaper('a1', 'landscape')
            ->output();
    }

    public function generatePayRegisterPdf($stateId, $branchId, $month, $year)
    {
        $companyData = collect($this->getCompanyDetails($stateId, $branchId))
            ->map(fn($item) => array_merge((array) $item, ['monthly_start_date' => \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d')]))
            ->toArray();
        // Fetch the active form for Pay Register
        $formCode = 'PR';
        $form = $this->getFirstActiveForm($stateId, $formCode);

        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        // Prepare data for PDF
        $data = [
            'details' => $companyData,
        ];

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)
            ->setPaper('a1', 'landscape')
            ->output();

    }

    public function generatechildLabour($stateId, $branchId, $month, $year)
    {
        $companyData = collect($this->getCompanyData($stateId, $branchId))->map(function ($item) use ($year, $month, $stateId) {
            $item->monthly_start_date = \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d');
            $city = DB::table('cityes')->where('state_id', $stateId)->select('city_name')->first();
            $item->city_name = $city->city_name ?? null;
            return $item;
        });

        $form = $this->getFirstActiveForm($stateId, 'CL');

        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }
        // Prepare data for PDF
            $data = [
                'details'    => $companyData,
                'title_name' => $form->form_name ?? '',
            ];


        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)
            ->setPaper('a4', 'landscape')
            ->output();
    }

    public function generateFORMBLWFList($stateId, $branchId, $month, $year)
    {
        // Get single row (object) instead of collection
        $detailsData = $this->getCompanyData($stateId, $branchId)->first();

        if (!$detailsData) {
            return back()->withErrors(['error' => 'No company data found for this state and branch.']);
        }

        $form = $this->getFirstActiveForm($stateId, 'QF');
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        // Cast to array for Blade ['key'] access
        $detailsDataArray = (array) $detailsData;
        $month = (int) $month;
        $data = [
            'detailsData' => $detailsDataArray,
            'year'        => $year,
            'month'        => $month,
        ];

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)
            ->setPaper('a4', 'landscape')
            ->output();
    }

    public function generateMaternity($stateId, $branchId, $month, $year)
    {
        $detailsData = collect($this->getCompanyDetails($stateId, $branchId))
            ->map(fn($item) => array_merge((array) $item, ['state' => $item->state_name ?? 'NIL']))
            ->toArray();

        if (empty($detailsData)) {
            return back()->withErrors(['error' => 'No company data found for this state and branch.']);
        }

        $form = $this->getFirstActiveForm($stateId, 'MF');
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
            'details' => $detailsData,
            'year' => $year,
            'month_name' => Carbon::createFromDate($year, $month, 1)->format('F'),
            'title_name' => $form['form_name']
        ])->setPaper('a4', 'landscape')->output();
    }


    public function generateFormD($stateId, $branchId, $month, $year)
    {
        $companyData = collect($this->getCompanyDetails($stateId, $branchId))
            ->map(fn($item) => array_merge((array) $item, [
                'monthly_start_date' => Carbon::create($year, $month, 1)->format('Y-m-d')
            ]))
            ->first();

        if (!$companyData) {
            return back()->withErrors(['error' => 'No company data found for this state and branch.']);
        }

        $form = $this->getFirstActiveForm($stateId, 'FD');
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
            'details' => $companyData
        ])->setPaper('a4', 'landscape')->output();
    }

    public function generateAccident($stateId, $branchId, $month, $year)
    {
        if (!($detailsData = $this->getCompanyData($stateId, $branchId)->first())) {
            return back()->withErrors(['error' => 'No company data found for this state and branch.']);
        }

        if (!($form = $this->getFirstActiveForm($stateId, 'AC')))
            return back()->withErrors(['error' => 'No active forms found for this state.']);

        $data = [
            'details' => $detailsData, // now a single array/object
        ];

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)->setPaper('a3', 'landscape')->output();

    }

    public function generateFormU($stateId, $branchId, $month, $year)
    {

        $currentYear = Carbon::now()->year;

        if ((int)$year < (int)$currentYear) {

        $detailsData = collect($this->getCompanyData($stateId, $branchId))->first();
        if (!$detailsData) {
            return back()->withErrors(['error' => 'No company data found for this state and branch.']);
        }

        $form = $this->getFirstActiveForm($stateId, 'FU');
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
            'Establishmentdetails' => collect([$detailsData]),
            'year' => $year
        ])->setPaper('a4', 'landscape')->output();
    }
}

    public function generateLeavelistformF($stateId, $branchId, $month, $year)
    {
        if (empty($detailsData = $this->getCompanyData($stateId, $branchId))) {
            return back()->withErrors(['error' => 'No company data found for this state and branch.']);
        }

        $detailsDataArray = collect($detailsData)
            ->map(fn($item) => isset($item->items[0]) ? (array) $item->items[0] : (array) $item)
            ->toArray();

        if (!$form = $this->getFirstActiveForm($stateId, 'LR')) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
            'details' => $detailsDataArray,
            'year' => $year,
        ])->setPaper('a4', 'landscape')->output();
    }

    public function generateLeavelistformH($stateId, $branchId, $month, $year)
    {
        if (empty($detailsData = $this->getCompanyData($stateId, $branchId))) {
            return back()->withErrors(['error' => 'No company data found for this state and branch.']);
        }

        $detailsDataArray = collect($detailsData)
            ->map(fn($item) => isset($item->items[0]) ? (array) $item->items[0] : (array) $item)
            ->toArray();

        if (!$form = $this->getFirstActiveForm($stateId, 'LH')) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
            'details' => $detailsDataArray,
            'year' => $year,
        ])->setPaper('a4', 'landscape')->output();
    }

    public function generateLeavelistformX($stateId, $branchId, $month, $year)
    {
        if (empty($detailsData = $this->getCompanyData($stateId, $branchId))) {
            return back()->withErrors(['error' => 'No company data found for this state and branch.']);
        }

        $detailsDataArray = collect($detailsData)
            ->map(fn($item) => isset($item->items[0]) ? (array) $item->items[0] : (array) $item)
            ->toArray();

        if (!$form = $this->getFirstActiveForm($stateId, 'LR')) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
            'details' => $detailsDataArray,
            'year' => $year,
        ])->setPaper('a4', 'landscape')->output();
    }

    public function generateSuspension($stateId, $branchId, $month, $year)
    {
        $firstRecord = collect($this->getCompanyData($stateId, $branchId))->first();
        if (!$firstRecord)
            return back()->withErrors(['error' => 'No company data found for this state and branch.']);

        $form = $this->getFirstActiveForm($stateId, 'SF');
        if (!$form)
            return back()->withErrors(['error' => 'No active forms found for this state.']);

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
            'details' => [(array) $firstRecord],
            'year' => $year,
            'monthyear' => Carbon::createFromDate($year, $month, 1)->format('F Y')
        ])->setPaper('a4', 'landscape')->output();
    }

    public function generateEaseofcompliance($stateId, $branchId, $month, $year)
    {
        $companyData = collect($this->getCompanyDetails($stateId, $branchId))
            ->map(fn($item) => array_merge((array) $item, ['monthly_start_date' => \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d')]))
            ->toArray();

        $form = $this->getFirstActiveForm($stateId, 'EC');
        if (!$form)
            return back()->withErrors(['error' => 'No active forms found for this state.']);

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
            'details' => $companyData,
        ])->setPaper('a2', 'landscape')->output();
    }

    public function generateAdvance($stateId, $branchId, $month, $year)
    {
        // Prepare company data with monthly start date
        $companyData = collect($this->getCompanyDetails($stateId, $branchId))
            ->map(fn($item) => array_merge((array) $item, [
                'monthly_start_date' => \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d')
            ]))
            ->toArray();

        // Get the first active form for 'EC'
        $form = $this->getFirstActiveForm($stateId, 'AD');
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        // Pass data to the view properly
        $data = ['details' => $companyData];

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)
            ->setPaper('a4', 'landscape')
            ->output();
    }

    public function generatelwfmonthly($stateId, $branchId, $month, $year)
    {
        // Prepare company data with year added
        $companyData = collect($this->getCompanyDetails($stateId, $branchId))
            ->map(fn($item) => array_merge((array) $item, [
                'year' => $year
            ]))
            ->toArray();

        // Get the first active form for 'LW'
        $form = $this->getFirstActiveForm($stateId, 'LW');
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        // Pass data to the view
        $data = ['details' => $companyData];

        return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)
            ->setPaper('a4', 'landscape')
            ->output();
    }

    private function getCompanyData($stateId, $branchId)
    {
        return DB::table('company as c')
            ->leftJoin('company_entity as ce', 'ce.company_id', '=', 'c.company_id')
            ->leftJoin('company_branch as cb', 'cb.company_entity_id', '=', 'ce.company_entity_id')
            ->leftJoin('states as st', 'st.id', '=', 'cb.branch_state_id')

            ->where('c.is_active', 1)
            ->where('st.id', $stateId)
            ->where('cb.branch_entity_id', $branchId)

            ->select('c.*', 'ce.*', 'cb.*', 'st.state_name')
            ->get();


    }


    private function getCompanyDetails($stateId, $branchId)
    {
        $data = DB::table('company as c')
            ->leftJoin('company_entity as ce', 'ce.company_id', '=', 'c.company_id')
            ->leftJoin('company_branch as cb', 'cb.company_entity_id', '=', 'ce.company_entity_id')
            ->leftJoin('states as st', 'st.id', '=', 'cb.branch_state_id')
            ->where('c.is_active', 1)
            ->where('st.id', $stateId)
            ->where('cb.branch_entity_id', $branchId)

            ->select('c.*', 'ce.*', 'cb.*', 'st.state_name')
            ->get(); // returns collection

        // Convert to array of arrays
        return $data->map(fn($item) => (array) $item)->toArray();
    }


    /**
     * Fetch the first active form for a given state and form code
     */
    private function getFirstActiveForm($stateId, $formCode)
    {
        return StateWiseAllForms::where('state_id', $stateId)
            ->where('is_active', 1)
            ->where('form_prefix', 'LIKE', "%__$formCode")
            ->first();
    }

public function CommonGenerateNil($stateId, $branchId, $month, $year, $functionname)
{
    $forms = DB::table('state_wise_forms as swf')
                ->join('states as s', 's.id', '=', 'swf.state_id')
                ->select('swf.*', 's.state_name', 'swf.form_name')
                ->where('swf.state_id', $stateId)
                ->where('swf.is_active', 1)
                ->whereNotNull('swf.paper_size')
                ->where('swf.paper_size', '!=', '')
                ->whereNotNull('swf.orientation')
                ->where('swf.orientation', '!=', '')
                // Only filter if $functionname provided
                ->when(!empty($functionname), function ($q) use ($functionname) {
                    $q->whereIn('swf.function_url_name', $functionname);
                })
                ->get();
    if ($forms->isEmpty()) {
        return response()->json(['error' => 'No forms found'], 404);
    }

    // Company info
    $company = DB::table('company_branch as cb')
        ->join('company_entity as ce', 'ce.company_entity_id', '=', 'cb.company_entity_id')
        ->join('company as c', 'c.company_id', '=', 'ce.company_id')
        ->select('c.*', 'ce.*', 'cb.*')
        ->where('cb.branch_entity_id', $branchId)
        ->where('cb.branch_state_id', $stateId)
        ->first();

    if (!$company) {
        return response()->json(['error' => 'Company/branch not found'], 404);
    }

    $displayMonthYear = Carbon::create($year, $month, 1)->format('F Y');

    // Date list
    $fromdate = Carbon::create($year, $month, 1);
    $todate = $fromdate->copy()->endOfMonth();
    $period = CarbonPeriod::create($fromdate, $todate);

    $dates = [];
    foreach ($period as $date) {
        $dates[] = $date->format('Y-m-d');
    }

    // Contribution period
    $fromValue = in_array($month, [4,5,6,7,8,9]) ? "April {$year}" : "October " . (in_array($month, [1,2,3]) ? $year - 1 : $year);
    $toValue = in_array($month, [4,5,6,7,8,9]) ? "September {$year}" : "March " . (in_array($month, [10,11,12]) ? $year + 1 : $year);

    $fromMonth = Carbon::parse($fromValue)->month;
    $toMonth   = Carbon::parse($toValue)->month;
    $fromYear  = Carbon::parse($fromValue)->year;
    $toYear    = Carbon::parse($toValue)->year;

    $periodMonths = [];
    $current = Carbon::parse($fromValue);
    $end = Carbon::parse($toValue);
    while ($current->lessThanOrEqualTo($end)) {
        $periodMonths[] = $current->format('F');
        $current->addMonth();
    }

    // Details array
    $details = [[
        'form_name' => $forms[0]->form_name ?? 'NIL',
        'company_name' => $company->company_name ?? 'NIL',
        'company_address' => $company->company_address ?? 'NIL',
        'nature_of_work' => $company->nature_of_work ?? 'NIL',
        'reg_no' => $company->reg_no ?? 'NIL',
        'entity_name' => $company->entity_name ?? 'NIL',
        'lin_number' => $company->lin_number ?? 'NIL',
        'working_from_time' => $company->working_from_time ?? 'NIL',
        'working_to_time' => $company->working_to_time ?? 'NIL',
        'interval_from_time' => $company->interval_from_time ?? 'NIL',
        'interval_to_time' => $company->interval_to_time ?? 'NIL',
        'periodMonths' => $periodMonths ?? 'NIL',
        'Contribution_Period_From' => $fromValue ?? 'NIL',
        'Contribution_Period_To' => $toValue ?? 'NIL',
        'branch_name' => $company->branch_name ?? 'NIL',
        'branch_address' => $company->branch_address ?? 'NIL',
        'location_code' => $company->location_code ?? 'NIL',
        'state_name' => $forms[0]->state_name ?? 'NIL',
        'esi_code' => $company->esic_number ?? 'NIL',
        'esi_local_office' => $company->esi_local_office ?? 'NIL',
        'year' => $year,
        'month' => $fromdate->format('F'),
    ]];

    // Temp folder
    $folderName = 'all_forms_' . time();
    $folderPath = storage_path('app/' . $folderName);
    mkdir($folderPath, 0777, true);

    $pdfPaths = [];

    // Generate all forms
    foreach ($forms as $form) {

        // Skip Haryana Bonus Form unless month is 11 or 12
        if ($form->html_form_name === 'haryana_form_c_bonus' && !in_array((int)$month, [11, 12])) {
            continue;
        }

        $viewPath = $form->directory_name . '.' . $form->html_form_name;

        $pdf = PDF::loadView($viewPath, [
            'stateId' => $stateId,
            'branchId' => $branchId,
            'month' => $fromdate->format('F'),
            'year' => $year,
            'company' => $company,
            'details' => $details,
            'stwa' => $form,
            'dates' => $dates,
            'displayMonthYear' => $displayMonthYear,
        ])->setPaper($form->paper_size ?? 'A4', $form->orientation ?? 'portrait');

        $fileName = strtoupper($form->html_form_name) . "_" . $fromdate->format('F_Y') . ".pdf";
        $pdfFullPath = $folderPath . '/' . $fileName;

        file_put_contents($pdfFullPath, $pdf->output());

        $pdfPaths[] = $pdfFullPath;
    }

    // Create ZIP
    $zipName = $forms[0]->state_name . "_FORMS_{$month}_{$year}_" . time() . ".zip";
    $zipPath = storage_path("app/$zipName");

    $zip = new ZipArchive;
    if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
        foreach (scandir($folderPath) as $file) {
            if ($file !== '.' && $file !== '..') {
                $zip->addFile($folderPath . '/' . $file, $file);
            }
        }
        $zip->close();
    }

    // Cleanup temporary folder PDFs
    foreach (scandir($folderPath) as $file) {
        if ($file !== '.' && $file !== '..') {
            unlink($folderPath . '/' . $file);
        }
    }
    rmdir($folderPath);

    // ✅ If $functionname exists, return PDF paths only
    if (!empty($functionname)) {
        return $zipPath;  // <-- here we return the PDFs
    }

    // Download ZIP and delete after sending
    return response()->download($zipPath)->deleteFileAfterSend(true);
}


    public function Processdfgeneratenil($stateId, $branchId, $month, $year, $functionname)
    {
        
        $pdfFunctions = is_array($functionname) ? $functionname : [];

        // 1️⃣ Get functions to generate PDFs from DB
        $pdfFunctionsFromDB = DB::table('state_wise_forms as swf')
            ->join('states as s', 's.id', '=', 'swf.state_id')
            ->where('swf.state_id', $stateId)
            ->where('swf.is_active', 1)
            ->when(!empty($pdfFunctions), function ($query) use ($pdfFunctions) {
                $query->whereIn('swf.function_url_name', $pdfFunctions);
            })
            ->pluck('swf.bulkss3pdfsave_functions')
            ->toArray();
        if (empty($pdfFunctionsFromDB)) {
            return back()->withErrors(['error' => 'No PDF functions found for this state.']);
        }

        $savedFiles = []; // store S3 URLs

        // 2️⃣ Generate PDFs and upload to S3
        foreach ($pdfFunctionsFromDB as $func) {
            try {
                $pdfContent = $this->$func($stateId, $branchId, $month, $year);
                if (!is_string($pdfContent) || empty($pdfContent)) continue;

                $fileType = strtolower($func);
                $filename = "{$year}_{$month}_{$fileType}.pdf";
                $folderPath = "state/{$stateId}/{$branchId}/nillgeneration/";

                $uploaded = $this->S3FileUploadController->uploadRawFile([
                    [
                        'content' => $pdfContent,
                        'foldername' => $folderPath,
                        'fileName' => $filename,
                        'document_type' => 'nill_generation',
                    ]
                ], 'lwfform', $branchId);

                if (!empty($uploaded[0]['url'])) {
                    $registeredUrl = ltrim(parse_url($uploaded[0]['url'], PHP_URL_PATH), '/');

                    // Save DB record
                    DB::table('pdf_registrations')->insert([
                        'branch_id' => $branchId,
                        'formtype' => 'nill_generation',
                        'registered_url' => $registeredUrl,
                        'state_id' => $stateId,
                        'formdate' => "{$year}-{$month}-00",
                        'is_active' => 1,
                        'updated_at' => now(),
                        'insert_record_date' => now(),
                    ]);

                    $savedFiles[] = $registeredUrl;
                }

            } catch (\Throwable $e) {
                continue; // skip errors
            }
        }

        if (empty($savedFiles)) {
            return back()->withErrors(['error' => 'No PDFs were generated.']);
        }

        // 3️⃣ Helper to collect only valid PDF paths

        $pdfsFromS3 = $this->collectPdfsStrict($savedFiles);

        $allPdfs = []; // Temporary local files

        // 4️⃣ Download PDFs from S3 or remote URLs
        foreach ($pdfsFromS3 as $filePath) {
            $tempFile = sys_get_temp_dir() . '/' . basename($filePath);

            if (str_starts_with($filePath, 'http')) {
                $response = Http::get($filePath);
                if ($response->ok()) {
                    file_put_contents($tempFile, $response->body());
                    $allPdfs[] = $tempFile;
                }
            } else {
                if (Storage::disk('s3')->exists($filePath)) {
                    $stream = Storage::disk('s3')->readStream($filePath);
                    file_put_contents($tempFile, $stream);
                    $allPdfs[] = $tempFile;
                }
            }
        }

        if (empty($allPdfs)) {
            return back()->withErrors(['error' => 'No PDFs found to create ZIP.']);
        }

        // 5️⃣ Create ZIP directly in storage/app
        $zipFileName = "nill_generation_{$stateId}_{$branchId}_{$month}_{$year}.zip";
        $zipPath = storage_path('app/' . $zipFileName);

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            return back()->withErrors(['error' => 'Could not create ZIP file.']);
        }

        foreach ($allPdfs as $file) {
            if (file_exists($file)) {
                $zip->addFile($file, basename($file));
            }
        }

        $zip->close();

        // 6️⃣ Clean up temporary files
        foreach ($allPdfs as $file) {
            if (file_exists($file)) {
                unlink($file);
            }
        }

        if (!empty($functionname)) {
            return $zipPath;  // <-- here we return the PDFs
        }
        // 7️⃣ Download the ZIP immediately and delete after sending
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }


    private function collectPdfsStrict($array)
    {
        $pdfs = [];

        foreach ($array as $value) {
            if (is_array($value)) {
                $pdfs = array_merge($pdfs, $this->collectPdfsStrict($value));
            } elseif (is_string($value) && !empty($value) && str_ends_with($value, '.pdf')) {
                $pdfs[] = $value;
            }
        }

        return $pdfs;
    }
        

    public function AutoGenerateNil($stateId, $branchId, $month, $year , array  $functionname = [] )
    {
        $stateName = DB::table('states')->where('id', $stateId)->value('state_name');
        if (!$stateName) return "Invalid State ID";
        // States using CommonGenerateNil
        $commonStates = ['haryana', 'delhi'];

        if (in_array(strtolower($stateName), $commonStates)) {
            return $this->CommonGenerateNil($stateId, $branchId, $month, $year ,$functionname);
        }

        return $this->Processdfgeneratenil($stateId, $branchId, $month, $year,$functionname);
    }


    public function downloadPdfsAsZip(Request $request)
    {
        $urls = $request->input('urls');
        $state_name = $request->input('state_name');
        $branch_name = $request->input('barnch_name');
        $month_year = $request->input('month_year');


        if (empty($urls)) {
            return back()->withErrors(['error' => 'No PDFs provided.']);
        }

        // Create a temporary file for the ZIP
        $zipFileName = $state_name . '_nil_generation_' . $branch_name . '_' . $month_year . date('ymdhis') . '.zip';
        $zipPath = storage_path($zipFileName);
        //dd($zipPath);
        $zip = new ZipArchive;

        if ($zip->open($zipPath, ZipArchive::CREATE) === true) {

            foreach ($urls as $url) {
                try {
                    // If your URLs are S3 paths (like 'state/29/...pdf'), get content from S3
                    // Assuming your S3 disk is set as 's3' in config/filesystems.php
                    $pdfContent = Storage::disk('s3')->get($url);
                    //dd($pdfContent);
                    // Extract the filename from the URL/path
                    $filename = basename($url);

                    // Add the PDF content to the ZIP
                    $zip->addFromString($filename, $pdfContent);
                } catch (\Exception $e) {
                    // Skip if file not found or error occurs
                    continue;
                }
            }

            $zip->close();

            // Return the ZIP as a download response
            return response()->download($zipPath, $zipFileName, [
                'Content-Type' => 'application/zip',
                'Content-Disposition' => 'attachment; filename="' . $zipFileName . '"',
            ]);
        }

        return back()->with(['success' => 'Nil Generation Download successfully']);

    }
}
