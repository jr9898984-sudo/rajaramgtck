<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\StateWiseAllForms;
use Carbon\Carbon;

class NilRegisterController extends Controller 
{
    /**
     * Generate a PDF for a specific form using only company details
     * 
     * @param int $stateId
     * @param int|null $branch_id
     * @return \Illuminate\Http\Response
     */
         public function generateAttendancePdf($stateId = 29, $branch_id = null, $month = 4, $year = 2025)
            {

                $companyData = collect($this->getCompanyData($stateId, $branch_id))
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
                        ->stream('attdence-form.pdf');

            }



        public function generatePayRegisterPdf($stateId = 29, $branch_id = null, $month = 4, $year = 2025)
        {
            // Fetch company details
           $companyData = collect($this->getCompanyDetails($stateId, $branch_id))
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
                ->stream('pay-register.pdf');

            }


    
            public function generatechildLabour($stateId = 29, $branch_id = null, $month = 4, $year = 2025)
            {
              $companyData = collect($this->getCompanyData($stateId, $branch_id))->map(function ($item) use ($year, $month, $stateId) { $item->monthly_start_date = \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d'); $city = DB::table('cityes')->where('state_id', $stateId)->select('city_name')->first(); $item->city_name = $city->city_name ?? null; return $item; });

                $form = $this->getFirstActiveForm($stateId, 'CL');

                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                // Prepare data for PDF
                $data = ['details' => $companyData];

                return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)
                    ->setPaper('a4', 'landscape')
                    ->stream('child-labour.pdf');
            }

                        
             public function generateFORMBLWFList($stateId = 29, $branchId = 4, $month = 4, $year = 2025)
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
                    ->stream('child-labour.pdf');
            }



            public function generateMaternity($stateId = 29, $branchId = 4, $month = 4, $year = 2025)
            {
                // Fetch company data for the given state and branch
                // $detailsData = $this->getCompanyData($stateId, $branchId);


               $detailsData = collect($this->getCompanyDetails($stateId, $branchId))
                                ->map(function ($item) {
                                    // Cast item to array
                                    $itemArray = (array) $item;

                                    // Add state_name from existing field (assuming it exists in $item)
                                    $itemArray['state'] = $itemArray['state_name'] ?? 'NIL';

                                    return $itemArray;
                                })
                                ->toArray();


                if (!$detailsData) {
                    return back()->withErrors(['error' => 'No company data found for this state and branch.']);
                }

                // Get the first active form for the state
                $form = $this->getFirstActiveForm($stateId, 'MF');
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                // Get month name from number using Carbon
                $month_name = Carbon::createFromDate($year, $month, 1)->format('F'); // e.g., "April"

                // Cast object to array for Blade ['key'] access
                $detailsDataArray = (array) $detailsData;

                // Prepare data for Blade view
                $data = [
                    'details' => $detailsDataArray,
                    'year' => $year,
                    'month_name' => $month_name,
                    'title_name' =>$form['form_name']
                ];  

                // Generate and stream the PDF
                return Pdf::loadView("{$form->directory_name}.{$form->html_form_name}", $data)
                    ->setPaper('a4', 'landscape')
                    ->stream('Maternity.pdf');
            }



                    private function getCompanyData($stateId, $branchId = 4)
                    {
                        return DB::table('company as c')
                ->leftJoin('company_entity as ce', 'ce.company_id', '=', 'c.company_id')
                ->leftJoin('company_branch as cb', 'cb.company_entity_id', '=', 'ce.company_entity_id')
                ->leftJoin('states as st', 'st.id', '=', 'cb.branch_state_id')
                
                ->where('c.is_active', 1)
                ->where('st.id', $stateId)
                ->where('cb.branch_entity_id', 4)

                ->select('c.*', 'ce.*', 'cb.*', 'st.state_name')
                ->get();

                
        }


        private function getCompanyDetails($stateId, $branchId = 4)
    {
        $data = DB::table('company as c')
                ->leftJoin('company_entity as ce', 'ce.company_id', '=', 'c.company_id')
                ->leftJoin('company_branch as cb', 'cb.company_entity_id', '=', 'ce.company_entity_id')
                ->leftJoin('states as st', 'st.id', '=', 'cb.branch_state_id')
                ->where('c.is_active', 1)
                ->where('st.id', $stateId)
                ->where('cb.branch_entity_id', 4)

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
}
