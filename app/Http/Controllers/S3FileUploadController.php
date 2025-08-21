<?php

namespace App\Http\Controllers;

use App\Helpers\CommonHelper;
use App\Models\SubmitDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Models\ContentRegister;
use App\Models\Calendar;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;



class S3FileUploadController extends Controller
{

    public function showForm(Request $request)
    {
        // Get a list of files from the "uploads/" directory in S3
        $files = Storage::disk('s3')->files('uploads');

        // Initialize categorized file arrays
        $imageFiles = [];
        $pdfFiles = [];
        $excelFiles = [];
        $otherFiles = [];

        foreach ($files as $file) {
            $fileUrl = Storage::disk('s3')->url($file);
            $fileExtension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            // Categorize files based on extension
            if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])) {
                $imageFiles[] = ['name' => basename($file), 'url' => $fileUrl, 'type' => 'Image'];
            } elseif ($fileExtension == 'pdf') {
                $pdfFiles[] = ['name' => basename($file), 'url' => $fileUrl, 'type' => 'PDF'];
            } elseif (in_array($fileExtension, ['xls', 'xlsx', 'csv'])) {
                $excelFiles[] = ['name' => basename($file), 'url' => $fileUrl, 'type' => 'Excel'];
            } else {
                $otherFiles[] = ['name' => basename($file), 'url' => $fileUrl, 'type' => 'Other'];
            }
        }

        // Pass categorized data to the view
        return view('admin-main-view', [
            'modelPopFiles' => ['s3.s3_upload-form'],
            'imageFiles' => $imageFiles,
            'pdfFiles' => $pdfFiles,
            'excelFiles' => $excelFiles,
            'otherFiles' => $otherFiles,
            'page' => "s3.s3_all_data_list",
        ]);
    }



    /**
     * Handle the file upload to AWS S3.
     */

    public function uploadFile(Request $request, $document_table = "", $document_id = "")
    {

        $request->validate([
            'files' => 'required|array',
            'files.*.file' => 'required',
            'files.*.foldername' => 'required|string',
            'files.*.fileName' => 'required|string',
        ]);


        // Loop through each file
        $errorFile = [];
        foreach ($request->input('files') as $fileData) {

            $file = $fileData['file']; // UploadedFile instance
            $folderPath = $fileData['foldername'];
            $fileName = $fileData['fileName'];

            if (!$file->storeAs($folderPath, $fileName, 's3')) {
                $errorFile['name'] = $fileData['document_type'];
            } else {
                SubmitDocument::create(['document_table' => $document_table, 'document_id' => $document_id, 'document_type' => $fileData['document_type'], 'document_file_path' => $folderPath . $fileName]);
            }
        }
    }



        public function uploadRawFile(array $files, $document_table = "", $document_id = "")
        {
            $uploadedUrls = [];

            // Log S3 disk config (except sensitive values)
            $s3Config = config('filesystems.disks.s3');
            if ($s3Config) {
                $safeConfig = $s3Config;
                if (isset($safeConfig['key'])) $safeConfig['key'] = '***';
                if (isset($safeConfig['secret'])) $safeConfig['secret'] = '***';
                logger()->info('S3 Disk Config', $safeConfig);
            } else {
                logger()->warning('S3 Disk config not found!');
            }

            foreach ($files as $fileData) {
                $content = $fileData['content']; // Raw binary content (PDF, etc.)
                $folderPath = $fileData['foldername']; // e.g., "state_1/entity_5/attendance_register/"
                $fileName = $fileData['fileName'];     // e.g., "monthly_attendance_5_2025_07.pdf"
                $documentType = $fileData['document_type'] ?? 'unknown';

                $fullPath = $folderPath . $fileName;
                // Log content type and size
                logger()->info("Preparing to upload file to S3", [
                    'full_path' => $fullPath,
                    'document_type' => $documentType,
                    'content_type' => gettype($content),
                    'content_is_empty' => empty($content),
                    'content_size' => is_string($content) ? strlen($content) : (is_resource($content) ? fstat($content)['size'] ?? null : null),
                ]);

                try {
                    $result = Storage::disk('s3')->put($fullPath, $content);
                    if ($result) {
                        // Save path in DB
                        SubmitDocument::create([
                            'document_table' => $document_table,
                            'document_id' => $document_id,
                            'document_type' => $documentType,
                            'document_file_path' => $fullPath,
                        ]);

                        // Generate accessible URL
                        $url = Storage::disk('s3')->url($fullPath);
                        $uploadedUrls[] = [
                            'type' => $documentType,
                            'url' => $url,
                            'path' => $fullPath,
                        ];
                    } else {
                        logger()->error('S3 put() returned false', [
                            'full_path' => $fullPath,
                            'document_type' => $documentType,
                        ]);
                    }
                } catch (\Exception $e) {
                    logger()->error('Exception during S3 upload', [
                        'full_path' => $fullPath,
                        'document_type' => $documentType,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                }
            }

            return $uploadedUrls;
        }



    public function getLatestFilesFromS3($entityId, $prefix = '')
    {
        $files = Storage::disk('s3')->allFiles(); // Fetch all files from S3
        $latestFiles = [];

        foreach ($files as $file) {
            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            $parts = explode('/', $file);

            if (count($parts) > 1) {
                $folder = $parts[count($parts) - 2]; // Extract parent folder name

                // Ensure folder name starts with prefix (if provided) and ends with _entityId
                $isValidFolder = (!$prefix || str_starts_with($folder, $prefix)) && str_ends_with($folder, "_{$entityId}");

                if ($isValidFolder) {
                    $lastModified = Storage::disk('s3')->lastModified($file);

                    // Keep only the latest file per folder
                    if (!isset($latestFiles[$folder]) || $lastModified > $latestFiles[$folder]['timestamp']) {
                        $latestFiles[$folder] = [
                            'timestamp' => $lastModified,
                            'url' => Storage::disk('s3')->url($file),
                            'extension' => $extension,
                        ];
                    }
                }
            }
        }

        // Assign placeholder image based on file type
        foreach ($latestFiles as &$file) {
            $file['imageurlpath'] = $this->getPlaceholderImage($file['extension']);
        }

        return $latestFiles;
    }



public function EntitysubmitDoc($entityId,$documentTable)
{
    // Fetch latest submitted documents related to the entity
    $latestFiles = DB::table('submit_document')
        ->where('document_id', $entityId)
        ->where('status', 1) // Match the entity ID
        ->where('document_table', $documentTable) // Ensure correct table
        ->orderBy('created_at', 'desc') // Get latest records first
        ->get()
        ->groupBy('document_type') // Group by document type
        ->map(function ($group) {
            return $group->sortByDesc('created_at')->first(); // Keep only the latest entry per type
        });

    // Initialize an array to store processed files
    $processedFiles = [];

    foreach ($latestFiles as $documentType => $file) {
        $filePath = $file->document_file_path;
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $createdAt = $file->created_at; // Fix: Fetch the created_at timestamp from the DB

        // Store the latest file per document type
        if (!isset($processedFiles[$documentType]) || $createdAt > $processedFiles[$documentType]['created_at']) {
            $processedFiles[$documentType] = [
                'created_at' => $createdAt,
                'url' =>  $filePath,
                'extension' => $extension,
                'imageurlpath' => CommonHelper::getPlaceholderImage($extension), // Assign placeholder image
            ];

        }
    }

    // Debug output

    return collect($processedFiles);
}








    public function getPrivateFileUrl(Request $request)
    {
        $filePath=$request->filePath;
        if (!$filePath || !Storage::disk('s3')->exists($filePath)) {
            return response()->json(['status'=>false,'error' => 'File not found'], 404);
        }

        // Generate a temporary signed URL (valid for 10 minutes)
        $url = Storage::disk('s3')->temporaryUrl($filePath, now()->addMinutes(10));

        return  response()->json(['status'=>true,'url' => $url], 200);;
    }





    /**
     * Delete a file from S3.
     */
    public function deleteFile(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string',
        ]);

        // Check if file exists
        if (Storage::disk('s3')->exists($request->file_path)) {
            Storage::disk('s3')->delete($request->file_path);
            return response()->json(['message' => 'File deleted successfully!']);
        }

        return response()->json(['error' => 'File not found!'], 404);
    }



}

