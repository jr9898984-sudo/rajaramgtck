<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use ZipArchive;
use Illuminate\Support\Str;
use App\Mail\BulkDownloadMail;
use App\Models\CompanyWiseBulkUpload;

class BulkReportMailController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'entity_id' => 'required',
            'branch_id' => 'required',
            'state_id' => 'required',
            'month' => 'required',
            'year' => 'required',
        ]);

        $month_year = $request->year . '-' . sprintf('%02d', $request->month);

        // Fetch the latest document file paths from the database
        $uploads = CompanyWiseBulkUpload::from('company_wise_bulk_uploads as cwb')
            ->joinSub(
                CompanyWiseBulkUpload::select('document_file_path', \DB::raw('MAX(created_at) AS latest_created'))
                    ->where('company_id', $request->company_id)
                    ->where('entity_id', $request->entity_id)
                    ->where('branch_id', $request->branch_id)
                    ->where('state_id', $request->state_id)
                    ->where('month_year', $month_year)
                    ->groupBy('document_file_path'), 'latest_docs', function ($join) {
                        $join->on('cwb.document_file_path', '=', 'latest_docs.document_file_path')
                             ->on('cwb.created_at', '=', 'latest_docs.latest_created');
                    })
            ->select('cwb.document_file_path')
            ->get();

        // Prepare array of file paths
        $filePaths = $uploads->pluck('document_file_path')->toArray();

        if (empty($filePaths)) {
            return response()->json(['message' => 'No files found in S3 folder.'], 404);
        }

        $zipName = 'bulk_' . now()->format('Ymd_His') . '.zip';
        $localZipPath = storage_path('app/public/' . $zipName);

        // Create a new ZIP archive
        $zip = new ZipArchive;
        if ($zip->open($localZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($filePaths as $path) {
                // Check if the file exists on S3
                if (Storage::disk('s3')->exists($path)) {
                    $content = Storage::disk('s3')->get($path);
                    $zip->addFromString(basename($path), $content);
                }
            }
            $zip->close();
        }

        // Define the custom message
        $customMessage = "Please find the attached bulk report ZIP file.";

        // Send email with the ZIP file as attachment
        Mail::to('anjali.c@greentickhr.com')->send(
            new BulkDownloadMail($localZipPath, $customMessage)
        );

        // Optional cleanup after sending email
        unlink($localZipPath);

        return response()->json(['message' => 'Email sent with ZIP attachment.']);
    }
}