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

use App\Mail\SendBranchStateZipMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;


class StateWiseFormDownloadController extends Controller
{
     public function __construct(
        NilRegisterController $NilRegisterController,
    


    ) {
        $this->NilRegisterController = $NilRegisterController;
      


    }


    public function downloadSelectedold(Request $request)
    {
        $email = optional($request->user())->email ?? null;

        // 1️⃣ Validate request
            $request->validate([
                'forms' => 'required|array|min:1',
                'method' => 'required|array|min:1',
                'state_id' => 'required|array|min:1',
                'branch_entity_id' => 'required|array|min:1',
                'selecteddate' => 'required|array|min:1',
                'selecteddate.*' => $request->input('titlename') === 'yearly' ? 'date_format:Y' : 'date_format:Y-m',
            ]);

        $forms = $request->input('forms', []);
        $methods = $request->input('method', []);
        $titlename = $request->input('titlename');

        // 2️⃣ Controllers list to check where methods exist
        $controllers = [
            \App\Http\Controllers\AllPdfGenrationForms::class,
            \App\Http\Controllers\EaseCompliancePdfController::class,
            \App\Http\Controllers\AccidentController::class,
            \App\Http\Controllers\WorkmenForm1Controller::class,
            \App\Http\Controllers\LeaveRegisterController::class,
            \App\Http\Controllers\NilRegisterController::class,
        ];

        $branchIds = array_unique($request->input('branch_entity_id'));
        $stateIds = array_unique($request->input('state_id'));
        $selectedDates = array_unique($request->input('selecteddate'));
        foreach ($branchIds as $branchId) {
            foreach ($stateIds as $stateId) {
                foreach ($selectedDates as $selectedDate) {
                    if($titlename === 'yearly'){
                            $year = $selectedDate;
                            $month = null; // you can handle year only queries accordingly
                        }else{
                            [$year, $month] = explode('-', $selectedDate);
                        }
                        
                        // 3️⃣ Get attendance range for this branch/month
                        $attendance = DB::table('monthly_attendance_records')
                            ->whereYear('monthly_start_date', $year)
                            ->whereMonth('monthly_start_date', $month)
                            ->where('branch_entity_id', $branchId)
                            ->select('monthly_start_date as start_date', 'monthly_end_date as end_date')
                            ->first();


                        // if (!$attendance) {
                        //     Log::warning("Attendance not found for Branch {$branchId}, Month {$selectedDate}");
                        //     continue;
                        // }

                        // 4️⃣ Get branch and state names
                    $branchName = DB::table('company_branch')
                        ->where('company_entity_id', $branchId)
                        ->value('branch_name');

                    $stateName = DB::table('states')
                        ->where('id', $stateId)
                        ->value('state_name');

                    // 5️⃣ Merge request data
                    $requestData = array_merge($request->all(), [
                        'branch_wise_downoload' => 1,
                        'branch_entity_id' => $branchId,
                        'state_id' => $stateId,
                        'branch_name' => $branchName,
                        'state_name' => $stateName,
                        'start_date' => $attendance->start_date ?? null,
                        'end_date' => $attendance->end_date ?? null,
                        'month_year' => $selectedDate,
                        'month' => $month,
                        'monthName' => date('M', mktime(0, 0, 0, $month, 1)),
                        'month_name' => ($month >= 1 && $month <= 6) ? 'jan–jun' : 'jul–dec',
                        'year' => $year,
                        'employee_id' => 0,
                    ]);
                    // $controller = app(\App\Http\Controllers\AllPdfGenrationForms::class);
                    // $method = 'MaternityPdf';
                    // // Convert array to Request
                    // $requestForController = new Request($requestData);
                    // // Call the method
                    // $files = call_user_func([$controller, $method], $requestForController);
                    //  dd($files);
                    // 6️⃣ Collect all matching methods into one flat array
                    $allMethods = [];

                    foreach ($forms as $index => $formId) {
                        $method = $methods[$index] ?? null;

                        if (!$method) continue;

                        foreach ($controllers as $controllerClass) {
                            $controllerInstance = app($controllerClass);
                            if (method_exists($controllerInstance, $method)) {
                                $allMethods[] = $method; // ✅ flat array of methods
                                break;
                            }
                        }
                    }

                    // 7️⃣ Run job & send ZIP if files exist
                    if (!empty($allMethods)) {
                        try {
                            // Run synchronously to get files
                            $job = new StateWiseBranchFormsDownloadJob(
                                $allMethods,
                                $requestData,
                                optional($request->user())->toArray()
                            );
                        $allFiles = $job->handle();
                            $allFiles = array_values(array_filter($allFiles, function ($item) {
                                return is_array($item) && !empty($item);
                            }));
                            if (!empty($allFiles)) {
                                // Dispatch email sending job
                                dispatch(new SendAllDownloadedFilesJob(
                                            $allFiles,
                                            $month,
                                            $year,
                                            $branchName ?? 'Branch',
                                            $stateName ?? 'State',
                                            $email ?? '',
                                            $titlename ?? '',
                                            count($allFiles) // total files
                                        ));


                                Log::info("Queued ZIP email for {$branchName} ({$stateName}) - {$month}/{$year}", [
                                    'total_files' => count($allFiles),
                                ]);
                            } else {
                                Log::warning("No files collected for Branch {$branchName}, State {$stateName}, Month {$month}-{$year}");
                            }

                        } catch (\Throwable $e) {
                            Log::error("Error processing Branch {$branchName}, State {$stateName}: " . $e->getMessage());
                        }
                    } else {
                        Log::warning("No valid methods found for Branch {$branchName}, State {$stateName}, Month {$month}-{$year}");
                    }
                }
            }
        }

        return back()->with('success', 'Your request has been accepted. You will be notified by email once processing is complete.');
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
