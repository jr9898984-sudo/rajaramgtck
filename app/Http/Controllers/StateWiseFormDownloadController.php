<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Jobs\StateWiseBranchFormsDownloadJob;
use App\Jobs\SendAllDownloadedFilesJob;
use App\Jobs\ProcessPdfRequestJob;

use App\Models\StateWiseAllForms;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;


class StateWiseFormDownloadController extends Controller
{
     public function __construct(
        NilRegisterController $NilRegisterController,

    ) {
        $this->NilRegisterController = $NilRegisterController;
    }



    public function downloadSelected(Request $request)
    {
        $forms   = $request->input('forms', []);
        $methods = $request->input('method', []);
            if (!empty($forms)) {
               $statewise = StateWiseAllForms::whereIn('id', $forms)
                ->where('is_active', 1)
                ->whereNotNull('function_url_name')  // ✅ exclude null values
                ->pluck('function_url_name', 'form_prefix');

            } else {
                return back()->with('error', 'No valid forms selected');
            }
            $forms = $request->input('forms', []); // e.g. [17]

            $requestData = collect($request->only([
                'branch_entity_id', 
                'state_id', 
                'selected_year',
                'selected_period'
            ]))
            ->map(function ($values) use ($forms) {
                // pick only selected form IDs and remove null/empty
                return collect($forms)
                    ->map(fn($id) => $values[$id] ?? null)
                    ->filter() // remove null/empty
                    ->values() // reindex numerically
                    ->toArray();
            })
            ->toArray();

          $requestData['year']  = $requestData['selected_year'];
        $requestData['month'] = $requestData['selected_period'];
        $requestData['branch_entity_id'] = $requestData['branch_entity_id'];
        $requestData['state_id'] = $requestData['state_id'];


        // Build start_date and month_year using Carbon
        $requestData['start_date'] = collect($requestData['selected_year'])
            ->map(function ($year, $key) use ($requestData) {
                $month = $requestData['selected_period'][$key] ?? '01';
                return Carbon::createFromFormat('Y-m-d', $year . '-' . $month . '-01')->format('Y-m');
            })
            ->toArray();

        $requestData['month_year'] = $requestData['start_date'];    


        $requestData['year'] = $requestData['selected_year'][0] ?? null;
        $requestData['month'] = $requestData['selected_period'][0] ?? null;
        $requestData['start_date'] = $requestData['start_date'][0] ?? null;
        $requestData['month_year'] = $requestData['month_year'][0] ?? null;
        $requestData['branch_entity_id'] = $requestData['branch_entity_id'][0] ?? null;
        $requestData['state_id'] = $requestData['state_id'][0] ?? null;

        $request->merge($requestData);
        $emailTo = session('user_details')->email;
        ProcessPdfRequestJob::dispatch($request->all(), $statewise, $emailTo);

        return back()->with('success', 'Your request has been accepted. You will be notified by email once processing is complete.');
    }


}
