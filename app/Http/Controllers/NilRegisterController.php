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

            // Get companies and states hierarchy
            $data['companies']  = $this->CompanyHierarchyController->getCompanyHierarchy();
            $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

            // 1. Fetch active branches with optional filters
            $branches = DB::table('company_branch as cb')
                    ->join('company_entity as ce', 'cb.company_entity_id', '=', 'ce.company_entity_id')
                    ->join('company as c', 'ce.company_id', '=', 'c.company_id')
                    ->join('states as s', 's.id', '=', 'cb.branch_state_id')
                    ->where('cb.is_active', 1)
                    ->whereNotNull('cb.registration_date')
                    ->where('s.state_name', 'Karnataka') // <- only Karnataka
                    ->when($companyId, fn($q) => $q->where('c.company_id', $companyId))
                    ->when($entityId, fn($q) => $q->where('ce.company_entity_id', $entityId))
                    ->when($branchId, fn($q) => $q->where('cb.branch_entity_id', $branchId))
                    ->select('cb.*', 'ce.entity_name', 'c.company_name', 's.id as state_id', 's.state_name')
                    ->get();

            // 2. Fetch all active PDF registrations grouped by branch-month
            $pdfRegistrations = DB::table('pdf_registrations')
                ->where('formtype', 'nill_generation')
                ->where('is_active', 1)
                ->get()
                ->groupBy(fn($item) => $item->branch_id . '-' . substr($item->formdate, 0, 7));

            $now = Carbon::now();

            // 3. Generate month-wise branch data safely
            $monthWiseBranches = $branches->flatMap(function ($branch) use ($now, $pdfRegistrations) {
                $start = Carbon::parse($branch->registration_date)->startOfMonth();
                $months = [];

                while ($start <= $now) {
                    $key = $branch->branch_entity_id . '-' . $start->format('Y-m');

                    $copy = (object) array_merge((array) $branch, [
                        'year'           => $start->year,
                        'month'          => $start->month,
                        'month_name'     => $start->format('F'),
                        'display_month'  => $start->format('M, Y'),
                        'registered_urls'=> isset($pdfRegistrations[$key])
                                            ? $pdfRegistrations[$key]->pluck('registered_url')->toArray()
                                            : []
                    ]);

                    $months[] = $copy;
                    $start->addMonth();
                }

                return $months;
            });

            // 4. Group by state
            $data['states'] = $monthWiseBranches->groupBy('state_id')->map(fn($branches) => [
                'state_name' => $branches->first()->state_name,
                'branches'   => $branches->map(fn($b) => (array) $b)->values()->toArray()
            ])->toArray();

            $data['page'] = "NillGeneration.nil_generation_pdf_list";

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
                    'dates'   => $dates,
                ];

             return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)
                        ->setPaper('a1', 'landscape')
                        ->output();
             }

        public function generatePayRegisterPdf($stateId, $branchId, $month, $year)
        {
               $companyData = collect($this->getCompanyDetails($stateId, $branchId))
                        ->map(fn($item) => array_merge((array)$item, ['monthly_start_date' => \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d')]))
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
                $companyData = collect($this->getCompanyData($stateId, $branchId))->map(function ($item) use ($year, $month, $stateId) { $item->monthly_start_date = \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d'); $city = DB::table('cityes')->where('state_id', $stateId)->select('city_name')->first(); $item->city_name = $city->city_name ?? null; return $item; });

                    $form = $this->getFirstActiveForm($stateId, 'CL');

                    if (!$form) {
                        return back()->withErrors(['error' => 'No active forms found for this state.']);
                    }
                    // Prepare data for PDF
                    $data = ['details' => $companyData];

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

                    // Optional debug
                        $data = [
                            'detailsData' => $detailsDataArray,
                            'year' => $year,
                            'Nilldata' => true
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
                            ->map(fn($item) => array_merge((array)$item, [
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

                    if (!($form = $this->getFirstActiveForm($stateId, 'AC'))) return back()->withErrors(['error' => 'No active forms found for this state.']);

                        $data = [
                            'details' => $detailsData, // now a single array/object
                        ];

                    return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)->setPaper('a3', 'landscape')->output();

                    }

                   public function generateFormU($stateId, $branchId, $month, $year)
                    {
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

                    public function generateLeavelistformF($stateId, $branchId, $month, $year)
                        {
                            if (empty($detailsData = $this->getCompanyData($stateId, $branchId))) {
                                return back()->withErrors(['error' => 'No company data found for this state and branch.']);
                            }

                            $detailsDataArray = collect($detailsData)
                                ->map(fn($item) => isset($item->items[0]) ? (array)$item->items[0] : (array)$item)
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
                                ->map(fn($item) => isset($item->items[0]) ? (array)$item->items[0] : (array)$item)
                                ->toArray();

                            if (!$form = $this->getFirstActiveForm($stateId, 'LH')) {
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
                            if (!$firstRecord) return back()->withErrors(['error' => 'No company data found for this state and branch.']);

                            $form = $this->getFirstActiveForm($stateId, 'SF');
                            if (!$form) return back()->withErrors(['error' => 'No active forms found for this state.']);

                            return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
                                'details' => [(array)$firstRecord],
                                'year' => $year,
                                'monthyear' => Carbon::createFromDate($year, $month, 1)->format('F')
                            ])->setPaper('a4', 'landscape')->output();
                        }

                       public function generateEaseofcompliance($stateId, $branchId, $month, $year)
                            {
                                $companyData = collect($this->getCompanyDetails($stateId, $branchId))
                                                ->map(fn($item) => array_merge((array)$item, ['monthly_start_date' => \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d')]))
                                                ->toArray();

                                $form = $this->getFirstActiveForm($stateId, 'EC');
                                if (!$form) return back()->withErrors(['error' => 'No active forms found for this state.']);

                                return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", [
                                    'details' => $companyData,
                                ])->setPaper('a2', 'landscape')->output();
                            }

                        public function generateAdvance($stateId, $branchId, $month, $year)
                            {
                                // Prepare company data with monthly start date
                                $companyData = collect($this->getCompanyDetails($stateId, $branchId))
                                    ->map(fn($item) => array_merge((array)$item, [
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
                                    ->map(fn($item) => array_merge((array)$item, [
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

                            private function getCompanyData($stateId, $branchId )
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


                           private function getCompanyDetails($stateId, $branchId )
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



                            public function Processdfgeneratenil($stateId, $branchId, $month, $year)
                            {


                                if (!$branchId || !$stateId || !$month || !$year) {
                                    return back()->withErrors(['error' => 'Branch, State, or Month/Year missing.']);
                                }

                                $pdfFunctions = [
                                    'generateAttendancePdf',
                                    'generateAdvance',
                                    'generateSuspension',
                                    'generatePayRegisterPdf',
                                    'generatechildLabour',
                                    'generateFORMBLWFList',
                                    'generateMaternity',
                                    'generateFormD',
                                    'generateAccident',
                                    'generateFormU',
                                    'generateLeavelistformF',
                                    'generateLeavelistformH',
                                    'generateEaseofcompliance',
                                    'generatelwfmonthly',
                                ];

                                $savedFiles = []; // store URLs of successfully saved PDFs

                                foreach ($pdfFunctions as $func) {
                                    try {
                                        $pdfContent = $this->$func($stateId, $branchId, $month, $year);

                                        if (!is_string($pdfContent) || empty($pdfContent)) continue;

                                        $fileType = strtolower($func);
                                        $filename = "{$year}_{$month}_{$fileType}.pdf";
                                        $folderPath = "state/{$stateId}/{$branchId}/nillgeneration/";

                                        $uploaded = $this->S3FileUploadController->uploadRawFile([[ 
                                            'content' => $pdfContent,
                                            'foldername' => $folderPath,
                                            'fileName' => $filename,
                                            'document_type' => 'nill_generation',
                                        ]], 'lwfform', $branchId);

                                        if (!empty($uploaded[0]['url'])) {
                                            $registeredUrl = ltrim(parse_url($uploaded[0]['url'], PHP_URL_PATH), '/');

                                            // Save each PDF as a separate DB record
                                            $formType = 'nill_generation';
                                            $formDate = "{$year}-{$month}-00";

                                            $data = [
                                                'branch_id' => $branchId,
                                                'formtype' => $formType,
                                                'registered_url' => $registeredUrl,
                                                'state_id' => $stateId,
                                                'formdate' => $formDate,
                                                'is_active' => 1,
                                                'updated_at' => now(),
                                                'insert_record_date' => now(),
                                            ];

                                            DB::table('pdf_registrations')->insert($data);
                                            $savedFiles[] = $registeredUrl;
                                        }

                                    } catch (\Throwable $e) {
                                        continue; // skip errors and continue
                                    }
                                }

                                if (empty($savedFiles)) {
                                    return back()->withErrors(['error' => 'No PDFs generated.']);
                                }

                                return back()->with(['success' => 'Nil Generation completed successfully. The download option is now available.']);
                                
                            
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
                                $zipFileName = $state_name . '_nil_generation_' . $branch_name . '_' . $month_year . '.zip';
                                $zipPath = storage_path($zipFileName);

                                $zip = new ZipArchive;

                                if ($zip->open($zipPath, ZipArchive::CREATE) === true) {

                                    foreach ($urls as $url) {
                                        try {
                                            // If your URLs are S3 paths (like 'state/29/...pdf'), get content from S3
                                            // Assuming your S3 disk is set as 's3' in config/filesystems.php
                                            $pdfContent = Storage::disk('s3')->get($url);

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
                                    return response()->download($zipPath)->deleteFileAfterSend(true);
                                }

                                return back()->with(['success' => 'Nil Generation Download successfully']);

                            }
                }
