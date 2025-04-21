<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Mail\BulkDownloadMail;
use App\Models\CompanyWiseBulkUpload;
use Aws\S3\S3Client;
use GuzzleHttp\Client;

class BulkReportMailController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'entity_id'  => 'required',
            'branch_id'  => 'required',
            'state_id'   => 'required',
            'month'      => 'required',
            'year'       => 'required',
            'email'      => 'required|email',
        ]);

        $month_year = $request->year . '-' . str_pad($request->month, 2, '0', STR_PAD_LEFT);

        // Fetch latest document paths (no duplicates)
        $uploads = CompanyWiseBulkUpload::from('bulk_submit_documents as cwb')
            ->joinSub(
                CompanyWiseBulkUpload::select('document_file_path', \DB::raw('MAX(created_at) as latest_created'))
                    ->where('company_id', $request->company_id)
                    ->where('entity_id', $request->entity_id)
                    ->where('branch_id', $request->branch_id)
                    ->where('state_id', $request->state_id)
                    ->where(function ($query) use ($month_year) {
                        $query->where('month_year', $month_year)
                            ->orWhereRaw('LEFT(month_year, 4) = ?', [substr($month_year, 0, 4)]);
                    })
                    ->groupBy('document_file_path'),
                'latest_docs',
                function ($join) {
                    $join->on('cwb.document_file_path', '=', 'latest_docs.document_file_path')
                         ->on('cwb.created_at', '=', 'latest_docs.latest_created');
                }
            )
            ->select('cwb.document_file_path')
            ->get();

        $filePaths = $uploads->pluck('document_file_path')->toArray();

        if (empty($filePaths)) {
            return response()->json(['message' => 'No files found for the selected filters.'], 404);
        }

        $bucketName = 'greentickhrbulkdownload';

        $s3 = new S3Client([
            'version' => 'latest',
            'region'  => env('AWS_DEFAULT_REGION'),
            'credentials' => [
                'key'    => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
            ],
        ]);

        $zipName = 'bulk_' . now()->format('Ymd_His') . '.zip';
        $localZipPath = storage_path('app/temp/' . $zipName);

        // Ensure temp folder exists
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0777, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($localZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            $client = new Client();

            foreach ($filePaths as $path) {
                try {
                    $cmd = $s3->getCommand('GetObject', [
                        'Bucket' => $bucketName,
                        'Key'    => $path,
                    ]);
                    $presignedRequest = $s3->createPresignedRequest($cmd, '+10 minutes');
                    $url = (string) $presignedRequest->getUri();

                    $response = $client->get($url);
                    $fileContents = $response->getBody()->getContents();
                    $zip->addFromString(basename($path), $fileContents);
                } catch (\Exception $e) {
                    \Log::error("Error adding file to ZIP: {$path} - " . $e->getMessage());
                }
            }

            $zip->close();
        } else {
            return response()->json(['message' => 'Could not create zip file.'], 500);
        }

        // Send email
        try {
            $ccEmails = ['techsupport@greentickhr.com'];

            Mail::to($request->email)
                ->cc($ccEmails)
                ->send(new BulkDownloadMail($localZipPath, 'Please find the attached bulk report ZIP file.'));
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to send email.',
                'error'   => $e->getMessage(),
            ], 500);
        }

        // Delete zip after sending
        if (file_exists($localZipPath)) {
            unlink($localZipPath);
        }

        return response()->json(['message' => 'Email sent with ZIP attachment.']);
    }
}
