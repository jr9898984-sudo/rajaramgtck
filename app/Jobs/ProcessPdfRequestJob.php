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

use App\Mail\SendBulkDownloadBranchReport;

class ProcessPdfRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $request;
    public $statewise;
    public $emailTo;

    public function __construct($request, $statewise, $emailTo)
    {
        $this->request = $request;       // Request data array
        $this->statewise = $statewise;   // Array of form => method
        $this->emailTo = $emailTo;       // Email recipient(s)
    }

    public function handle()
    {
        $request = $this->request;
        $statewise = $this->statewise;
        $emailTo = $this->emailTo;

        // Fetch attendance record for the branch/month
        $attendance = $this->getAttendance($request);
        $att = $attendance['attendance'] ?? null;

        // Merge start & end dates safely into request
        if (isset($att->start_date)) {
            $request = array_merge($request, [
                'start_date' => $att->start_date,
                'end_date' => $att->end_date,
            ]);
        }

        // Merge form types for HRBR & HRRD
        $formPrefixes = [];
        if (isset($statewise['HRBR'])) $formPrefixes[] = 'HRBR';
        if (isset($statewise['HRRD'])) $formPrefixes[] = 'HRRD';

        $form_prefix_HRFI = 'HRFI';
        $formPrefixes_HRF2 = 'HRF2';

        if (!empty($formPrefixes)) {
            $request = array_merge($request, [
                'formtype' => ['BonusReg', 'DeductionReg'],
                'form_prefix' => $formPrefixes,
                'form_prefix_HRFI' => $form_prefix_HRFI,
                'formPrefixes_HRF2' => $formPrefixes_HRF2,
            ]);
        }

        $requestObj = Request::create('/', 'POST', $request);

        // List of controllers to execute for generating PDFs
        $controllers = [
            \App\Http\Controllers\AllPdfGenrationForms::class,
            \App\Http\Controllers\EaseCompliancePdfController::class,
            \App\Http\Controllers\AccidentController::class,
            \App\Http\Controllers\WorkmenForm1Controller::class,
            \App\Http\Controllers\LeaveRegisterController::class,
            \App\Http\Controllers\NilRegisterController::class,
            \App\Http\Controllers\HaryanaController::class,
            \App\Http\Controllers\DeductionRegisterController::class,
        ];

        $allResponses = [];

        // Loop through each form and execute controller method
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

        // Separate responses into groups: 3 items = group1, 2 items = group2, null = nullGroup
        $group1 = [];
        $group2 = [];
        $nullGroup = [];

        foreach ($allResponses as $key => $value) {
            if (is_null($value)) {
                $nullGroup[$key] = null;
            } elseif (is_array($value)) {
                $count = count($value);
                if ($count == 3) $group1[$key] = $value;
                elseif ($count == 2) $group2[$key] = $value;
            }
        }

        // Flatten group2 arrays without overwriting keys
      $group2_array2 = [];

        if (is_array($group2)) {
            foreach ($group2 as $subArray) {

                if (!is_array($subArray)) {
                    continue;
                }

                foreach ($subArray as $inner) {

                    if (!is_array($inner)) {
                        continue;
                    }

                    foreach ($inner as $key => $value) {
                        if (!in_array($key, ['status', 'message'], true)) {
                            $group2_array2[$key][] = $value;
                        }
                    }
                }
            }
        }

        // Filter group1 to remove unnecessary keys
        $result = [];
        foreach ($group1 as $mainCode => $data) {
            $filteredData = array_filter($data, fn($v,$k) => !in_array($k,['status','message']), ARRAY_FILTER_USE_BOTH);
            if (!empty($filteredData)) $result[$mainCode] = $filteredData;
        }

        // Merge all groups into final array
        $final = array_merge($result, $group2_array2, $nullGroup);

        // NIL PDF generation
        $nullArray = array_filter($final, fn($v) => is_null($v));
        $nilFunctions = [];
        foreach ($nullArray as $formPrefix => $response) {
            $isNil = is_null($response) || (is_array($response) && empty(array_filter($response)));
            if ($isNil && isset($statewise[$formPrefix])) $nilFunctions[] = $statewise[$formPrefix];
        }

        $zipLocal = null;
        if (!empty($nilFunctions)) {
            $zipLocal = app(\App\Http\Controllers\NilRegisterController::class)
                ->AutoGenerateNil(
                    $requestObj->state_id,
                    $requestObj->branch_entity_id,
                    $requestObj->month,
                    $requestObj->year,
                    $nilFunctions
                );
        }

        // Flatten final links and remove duplicates
        $flattenFinal = [];
        foreach ($final as $value) {
            if (is_array($value)) {
                foreach ($value as $v) if (!is_null($v)) $flattenFinal[] = $v;
            } elseif (!is_null($value)) $flattenFinal[] = $value;
        }
        $finallink = array_values(array_unique($flattenFinal));

        // Collect PDFs from S3 or HTTP
        $pdfsFromS3 = $this->collectPdfsStrict($finallink ?? []);
        $allPdfs = [];
        $tempFiles = [];

        foreach ($pdfsFromS3 as $filePath) {
            $parts = explode('/', $filePath);
            $lastSegments = implode('_', array_slice($parts,-2));
            $tempFile = tempnam(sys_get_temp_dir(), 'pdf_') . '_' . $lastSegments;

            if (str_starts_with($filePath,'http')) {
                $response = Http::timeout(30)->withOptions(['stream'=>true])->get($filePath);
                if ($response->ok()) {
                    $out = fopen($tempFile,'w');
                    stream_copy_to_stream($response->toPsrResponse()->getBody()->detach(), $out);
                    fclose($out);
                }
            } else {
                if (Storage::disk('s3')->exists($filePath)) {
                    $in = Storage::disk('s3')->readStream($filePath);
                    $out = fopen($tempFile,'w');
                    stream_copy_to_stream($in,$out);
                    fclose($in);
                    fclose($out);
                }
            }

            $allPdfs[] = $tempFile;
            $tempFiles[] = $tempFile;
        }

        // Create intermediate ZIP of all PDFs
        $zipPath = storage_path('app/zips/all_pdfs_' . uniqid() . '.zip');
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE|ZipArchive::OVERWRITE) === true) {
            foreach ($allPdfs as $file) {
                if (file_exists($file)) $zip->addFile($file, basename($file));
            }
            $zip->close();
        }

        // Cleanup temp files
        foreach ($tempFiles as $file) @unlink($file);

        // Merge intermediate ZIP and NIL ZIP if exists
        $fmergeallPdfs = array_filter([$zipPath, $zipLocal]);
        $zipDir = storage_path('app/zips');
        if (!File::exists($zipDir)) File::makeDirectory($zipDir,0755,true);

        $finalZipPath = $zipDir . '/FINAL_ALL_PDFS_' . time() . '.zip';
        $finalZip = new ZipArchive();
        if ($finalZip->open($finalZipPath, ZipArchive::CREATE|ZipArchive::OVERWRITE) === true) {
            foreach ($fmergeallPdfs as $zipFile) {
                if (!file_exists($zipFile)) continue;
                $sourceZip = new ZipArchive();
                if ($sourceZip->open($zipFile) === true) {
                    for ($i=0;$i<$sourceZip->numFiles;$i++) {
                        $fileInfo = $sourceZip->statIndex($i);
                        $fileName = $fileInfo['name'];
                        if (strtolower(pathinfo($fileName,PATHINFO_EXTENSION))!=='pdf') continue;
                        $uniqueName = time().'_'.uniqid().'_'.basename($fileName);
                        $finalZip->addFromString($uniqueName, $sourceZip->getFromIndex($i));
                    }
                    $sourceZip->close();
                }
            }
            $finalZip->close();
        }

        // Branch info
        $branchWithState = DB::table('company_branch as cb')
            ->join('states as s','s.id','=','cb.branch_state_id')
            ->where('cb.branch_entity_id',$request['branch_entity_id'])
            ->where('cb.branch_state_id',$request['state_id'])
            ->select('cb.branch_name','s.state_name')
            ->first();

        $year = $requestObj->year ?? date('Y');
        $monthName = $requestObj->start_date ? Carbon::parse($requestObj->start_date.'-01')->format('F') : null;
        $branchName = $branchWithState->branch_name ?? 'Default Branch';
        $stateName = $branchWithState->state_name ?? 'Default State';
        $titlename = 'Bulk -';

        // Send email with final ZIP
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

        // Cleanup final ZIP after sending
        if (file_exists($finalZipPath)) unlink($finalZipPath);
    }

    // Recursively collect all PDFs from nested arrays
    private function collectPdfsStrict(array $array): array
    {
        $pdfs = [];
        foreach ($array as $value) {
            if (is_array($value)) $pdfs = array_merge($pdfs, $this->collectPdfsStrict($value));
            elseif (is_string($value) && !empty($value) && str_ends_with($value,'.pdf')) $pdfs[] = $value;
        }
        return $pdfs;
    }

    // Fetch attendance record for branch and month
    protected function getAttendance($request)
    {
        $attendance = DB::table('monthly_attendance_records')
            ->join('company_branch','company_branch.branch_entity_id','=','monthly_attendance_records.branch_entity_id')
            ->whereMonth('monthly_attendance_records.monthly_start_date',$request['month'])
            ->whereYear('monthly_attendance_records.monthly_start_date',$request['year'])
            ->where([
                ['monthly_attendance_records.branch_entity_id',$request['branch_entity_id']],
                ['monthly_attendance_records.is_active',1],
                ['company_branch.is_active',1]
            ])
            ->select(
                'monthly_attendance_records.monthly_start_date as start_date',
                'monthly_attendance_records.monthly_end_date as end_date'
            )
            ->first();

        return ['attendance'=>$attendance];
    }
}
