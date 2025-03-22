<?php

namespace App\Http\Controllers;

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
        
        public function uploadFile(Request $request)
        {
            // Validate input
            $request->validate([
                'files' => 'required|array',
                'files.*.file' => 'required|file|mimes:xlsx,xls,csv,pdf,jpg,jpeg,png,avif|max:5120',
                'files.*.foldername' => 'required|string',
                'files.*.fileName' => 'required|string',
            ]);
        
            // Loop through each file
            foreach ($request->input('files') as $fileData) {
                $file = $fileData['file']; // UploadedFile instance
                $folderPath = $fileData['foldername'];
                $fileName = $fileData['fileName'];
        
                // Upload file to S3
                if (!$file->storeAs($folderPath, $fileName, 's3')) {
                    return redirect()->back()->withErrors(['error' => 'S3 Data Not Saved.']);
                }
            }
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

