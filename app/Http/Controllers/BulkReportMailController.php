<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use ZipArchive;
use Illuminate\Support\Str;
use App\Mail\BulkDownloadMail;

class BulkReportMailController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'company_id' => 'required|string',
            'entity_id' => 'required|string',
            'branch_id' => 'required|string',
            'month' => 'required|numeric|min:1|max:12',
            'year' => 'required|numeric|min:2000',
            'message' => 'nullable|string',
        ]);

        $path = 'reports/' . $request->company_id . '/' . $request->entity_id . '/' .
                $request->branch_id . '/' . $request->year . '/' . str_pad($request->month, 2, '0', STR_PAD_LEFT) . '/';

        $files = Storage::disk('s3')->files($path);

        if (empty($files)) {
            return response()->json(['message' => 'No files found in S3 folder.'], 404);
        }

        $zipName = 'bulk_' . now()->format('Ymd_His') . '.zip';
        $localZipPath = storage_path('app/public/' . $zipName);

        $zip = new ZipArchive;
        if ($zip->open($localZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($files as $file) {
                if (Str::endsWith($file, '.pdf')) {
                    $content = Storage::disk('s3')->get($file);
                    $zip->addFromString(basename($file), $content);
                }
            }
            $zip->close();
        }

        // Send email
        Mail::to(auth()->user()->email)->send(
            new BulkDownloadMail($localZipPath, $request->message)
        );

        unlink($localZipPath); // optional cleanup

        return response()->json(['message' => 'Email sent with ZIP attachment.']);
    }
}
