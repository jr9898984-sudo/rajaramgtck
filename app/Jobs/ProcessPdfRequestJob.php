<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use ZipArchive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;



use App\Jobs\StateWiseBranchFormsDownloadJob;
use App\Jobs\SendAllDownloadedFilesJob;
use App\Jobs\ProcessPdfRequestJob;

use App\Models\StateWiseAllForms;

use App\Mail\SendBulkDownloadBranchReport;



class ProcessPdfRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $request;
    public $statewise;
    public $emailTo;

    public function __construct($request, $statewise, $emailTo)
    {
        $this->request = $request; // array
        $this->statewise   = $statewise;   // array of form => method
        $this->emailTo     = $emailTo;
    }
  public function handle()
    {
        
      $request   = $this->request;
      $statewise  =  $this->statewise;  // array of form => method
      $emailTo  = $this->emailTo;

       $attendance = $this->getAttendance($request);
        $att = $attendance['attendance'] ?? null;

    // 2️⃣ Safe merge start & end date
    if (isset($att->start_date)) {
        $request = array_merge($request, [
            'start_date' => $att->start_date,
            'end_date'   => $att->end_date,
        ]);
    }

    // 3️⃣ Merge specific form types
    $formPrefixes = [];
    if (isset($statewise['HRBR'])) $formPrefixes[] = 'HRBR';
    if (isset($statewise['HRRD'])) $formPrefixes[] = 'HRRD';

    $form_prefix_HRFI = 'HRFI'?? null;
    $formPrefixes_HRF2 = 'HRF2' ?? null;

    if (!empty($formPrefixes)) {
        $request = array_merge($request, [
            'formtype'          => ['BonusReg', 'DeductionReg'],
            'form_prefix'       => $formPrefixes,
            'form_prefix_HRFI'  => $form_prefix_HRFI,
            'formPrefixes_HRF2' => $formPrefixes_HRF2,
        ]);
    }

    $requestObj = Request::create('/', 'POST', $request);
        // 4️⃣ Controllers
        $controllers = [
            \App\Http\Controllers\AllPdfGenrationForms::class,
            \App\Http\Controllers\EaseCompliancePdfController::class,
            \App\Http\Controllers\AccidentController::class,
            \App\Http\Controllers\WorkmenForm1Controller::class,
            \App\Http\Controllers\LeaveRegisterController::class,
            \App\Http\Controllers\NilRegisterController::class,
            \App\Http\Controllers\HaryanaController::class,
            \App\Http\Controllers\DeductionRegisterController::class,
            \App\Http\Controllers\WorkmenForm1Controller::class
        ];
        $allResponses = [];
        // 5️⃣ Execute all methods
        foreach ($statewise as $formPrefix => $methodName) {
            $methodFound = false;

            foreach ($controllers as $controllerClass) {
                $controller = app($controllerClass);

                if (method_exists($controller, $methodName)) {
                    $allResponses[$formPrefix] = $controller->$methodName($requestObj);
                    $methodFound = true;
                    break;
                }
            }

            if (!$methodFound) {
                Log::warning("Method {$methodName} not found for {$formPrefix}");
            }
        }

        $group1 = []; // multi-item arrays
        $group2 = []; // single-item arrays
        $group3 = []; // nulls

        foreach ($allResponses as $key => $value) {
            if (is_null($value)) {
                $group3[$key] = $value;
            } elseif (is_array($value)) {
                $count = count($value);
                if ($count > 1) {
                    $group1[$key] = $value;
                } elseif ($count === 1) {
                    $group2[$key] = $value;
                }
            }
        }

            $allResponsesGrouped = [
                'group1' => $group1,
                'group2' => $group2,
                'group3' => $group3
            ];

            $fixedGroup1 = [];

        foreach ($group1 as $groupPrefix => $items) {

            // 🟢 Case 1: Simple prefix => URL array (HRFI / HRF2)
            if (is_array($items) && array_key_exists($groupPrefix, $items)) {
                $fixedGroup1[$groupPrefix] = [
                    $groupPrefix => $items[$groupPrefix]
                ];
                continue;
            }

            // 🟢 Case 2: Nested structured array (HRBR / HRRD)
            if (is_array($items)) {
                foreach ($items as $innerPrefix => $data) {
                    if ($innerPrefix === $groupPrefix) {
                        $fixedGroup1[$groupPrefix][$innerPrefix] = $data;
                    }
                }
            }
        }

        // ✅ Replace group1
        $group1 = $fixedGroup1;

        // ✅ Now build final grouped response
        $allResponsesGrouped = [
            'group1' => $group1,
            'group2' => $group2,
            'group3' => $group3
        ];
 
        $group1_part1 = []; // HRBR, HRRD (nested)
        $group1_part2 = []; // HRFI, HRF2 (simple)

        foreach ($group1 as $groupPrefix => $items) {

            // Safety check
            if (!is_array($items) || !array_key_exists($groupPrefix, $items)) {
                continue;
            }

            // 🔹 NESTED STRUCTURE → PART 1
            if (is_array($items[$groupPrefix])) {
                $group1_part1[$groupPrefix] = [
                    $groupPrefix => $items[$groupPrefix]
                ];
            }
            // 🔹 SIMPLE STRUCTURE → PART 2
            else {
                $group1_part2[$groupPrefix] = [
                    $groupPrefix => $items[$groupPrefix]
                ];
            }
        }

        $fixed_part1 = [];

        foreach ($group1_part1 as $prefix => $data) {

            // extract the real value safely
            $value = $data[$prefix][$prefix] ?? null;

            // keep ONE level only
            $fixed_part1[$prefix] = [
                $prefix => $value
            ];
        }

        $group1_part1 = $fixed_part1;
        $allResponsesGrouped = [
            'group1_part1' => $group1_part1,
            'group1_part2' => $group1_part2,
            'group2'       => $group2,
            'group3'       => $group3
        ];
        // Merge group1 into group2 and group3
        foreach (['group1_part1', 'group1_part2'] as $grp) {
            foreach ($$grp as $key => $items) {
                foreach ($items as $subKey => $value) {
                    if ($value !== null) {
                        // Non-null → merge into group2 keeping structure
                        if (!isset($group2[$subKey])) {
                            $group2[$subKey] = [];
                        }
                        $group2[$subKey][$subKey] = $value;
                    } else {
                        // Null → merge into group3 as simple null
                        $group3[$subKey] = null;
                    }
                }
            }
        }

        $allResponsesGrouped = [
            'group2'       => $group2,
            'group3'       => $group3
        ];
            $nilFunctions = [];

            foreach ($group3 as $formPrefix => $response) {
                $isNil = is_null($response) || (is_array($response) && empty(array_filter($response)));

                if ($isNil && isset($statewise[$formPrefix])) {
                    $nilFunctions[] = $statewise[$formPrefix];
                }
            }

            // 7️⃣ Auto-generate NIL PDFs
            if (!empty($nilFunctions)) {
                $nilFunctionPath = app(\App\Http\Controllers\NilRegisterController::class)
                    ->AutoGenerateNil(
                        $requestObj->state_id,
                        $requestObj->branch_entity_id,
                        $requestObj->month,
                        $requestObj->year,
                        $nilFunctions
                    );
            }
        $s3       = $group2 ?? null;
        $zipLocal  = $nilFunctionPath ?? null;
        // Assume these arrays are already populated
        $allPdfs = [];

       
    $pdfsFromS3 = $this->collectPdfsStrict($s3 ?? []);
        $allPdfs    = [];
        $tempFiles  = [];

        foreach ($pdfsFromS3 as $filePath) {
            // ✅ Extract last 2 segments of path (like /nfform/2021_02.pdf)
            $parts = explode('/', $filePath);
            $lastSegments = implode('_', array_slice($parts, -2)); // nfform_2021_02.pdf

            // ✅ Unique temp file with partial original path
            $tempFile = tempnam(sys_get_temp_dir(), 'pdf_') . '_' . $lastSegments;

            if (str_starts_with($filePath, 'http')) {
                $response = Http::timeout(30)
                    ->withOptions(['stream' => true])
                    ->get($filePath);

                if (! $response->ok()) continue;

                $bodyStream = $response->toPsrResponse()->getBody();
                $out = fopen($tempFile, 'w');
                stream_copy_to_stream($bodyStream->detach(), $out);
                fclose($out);

            } else {
                if (! Storage::disk('s3')->exists($filePath)) continue;

                $in  = Storage::disk('s3')->readStream($filePath);
                $out = fopen($tempFile, 'w');

                stream_copy_to_stream($in, $out);

                fclose($in);
                fclose($out);
            }

            // ✅ Track full path temp files
            $allPdfs[]   = $tempFile;
            $tempFiles[] = $tempFile;
        }
        file_put_contents(storage_path('app/zips/test.txt'), 'test') or dd('Cannot write!');

        // ✅ Create ZIP
        $zipPath = storage_path('app/all_pdfs.zip');
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {

            foreach ($allPdfs as $file) {
                if (file_exists($file)) {
                    $zip->addFile($file, basename($file));
                }
            }

            $zip->close();
        }

        // ✅ Cleanup temp files (IMPORTANT in prod)
        foreach ($tempFiles as $file) {
            @unlink($file);
        }

            $fmergeallPdfs = [$zipPath, $zipLocal]; // ✅ now it's an array



          $zipDir = storage_path('app/zips');

            // ✅ Create directory if not exists
            if (!File::exists($zipDir)) {
                File::makeDirectory($zipDir, 0755, true);
            }

            // ✅ Final ZIP path
            $finalZipPath = $zipDir . '/FINAL_ALL_PDFS_' . time() . '.zip';

            $finalZip = new ZipArchive();

            if ($finalZip->open($finalZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \Exception('Unable to create final ZIP at ' . $finalZipPath);
            }
        //     // final zip path
        //    $finalZipPath = public_path('FINAL_ALL_PDFS_' . time() . '.zip');

        //     $finalZip = new ZipArchive();

        //     if ($finalZip->open($finalZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        //         throw new \Exception('Unable to create final ZIP');
        //     }

            foreach ($fmergeallPdfs as $zipPath) {

                if (!file_exists($zipPath)) {
                    continue;
                }

                $sourceZip = new ZipArchive();

                if ($sourceZip->open($zipPath) === true) {

                    for ($i = 0; $i < $sourceZip->numFiles; $i++) {

                        $fileInfo = $sourceZip->statIndex($i);
                        $fileName = $fileInfo['name'];

                        // ✅ Only PDF files
                        if (strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) !== 'pdf') {
                            continue;
                        }

                        // ✅ Unique filename
                        $uniqueName = time() . '_' . uniqid() . '_' . basename($fileName);

                        $finalZip->addFromString(
                            $uniqueName,
                            $sourceZip->getFromIndex($i)
                        );
                    }

                    $sourceZip->close();
                }
            }

            $finalZip->close();
            // Branch + State
            $branchWithState = DB::table('company_branch as cb')
                 ->join('states as s', 's.id', '=', 'cb.branch_state_id')
                ->where('cb.branch_entity_id', $request['branch_entity_id'])
                 ->where('cb.branch_state_id', $request['state_id'])
                ->select('cb.branch_name')
                ->first();


            // Month & year
            $year = $requestObj->year ?? date('Y');

            $monthName = $requestObj->start_date
                ? Carbon::parse($requestObj->start_date . '-01')->format('F')
                : null;

            // Branch & state
            $branchName = $branchWithState->branch_name ?? 'Default Branch';
            $stateName  = $branchWithState->state_name ?? 'Default State';

            // Report title
            $titlename = 'PDF Report';

            // Send email (FIXED)
            Mail::to($emailTo)->send(
                new SendBulkDownloadBranchReport(
                    $monthName,
                    $year,
                    $branchName,
                    $stateName,
                    $titlename,
                    $finalZipPath
                )
            );
            if (file_exists($finalZipPath)) {
                unlink($finalZipPath);
            }

     }
     private function collectPdfsStrict(array $array): array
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

            
        protected function getAttendance( $request)
        {
            $attendance = DB::table('monthly_attendance_records')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'monthly_attendance_records.branch_entity_id')
                ->whereMonth('monthly_attendance_records.monthly_start_date', $request['month'])
                ->whereYear('monthly_attendance_records.monthly_start_date', $request['year'])
                ->where([
                    ['monthly_attendance_records.branch_entity_id', $request['branch_entity_id']],
                    ['monthly_attendance_records.is_active', 1],
                    ['company_branch.is_active', 1],
                ])
                ->select(
                    'monthly_attendance_records.monthly_start_date as start_date',
                    'monthly_attendance_records.monthly_end_date as end_date',
                )
                ->first();

            return [
                'attendance' => $attendance
            ];
        }
    }

