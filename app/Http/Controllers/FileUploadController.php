<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function downloadSample()
    {
        // Define the relative path to the file in the public disk
        $filePath = 'uploads/Holidays.xlsx';

        // Check if the file exists in the public storage disk
        if (Storage::disk('public')->exists($filePath)) {
            // Return the file for download
            return response()->download(
                Storage::disk('public')->path($filePath), // Full path to the file
                'Holidays.xlsx', // Name for the downloaded file
                ['Content-Type' => Storage::disk('public')->mimeType($filePath)] // MIME type
            );
        }

        // Return error if the file does not exist
        return response()->json(['error' => 'Sample file not found'], 404);
    }

    public function downloadPayrollSample()
    {
        // Define the relative path to the file in the public disk
        $filePath = 'uploads/Payroll.xlsx';

        // Check if the file exists in the public storage disk
        if (Storage::disk('public')->exists($filePath)) {
            // Return the file for download
            return response()->download(
                Storage::disk('public')->path($filePath), // Full path to the file
                'Payroll.xlsx', // Name for the downloaded file
                ['Content-Type' => Storage::disk('public')->mimeType($filePath)] // MIME type
            );
        }

        // Return error if the file does not exist
        return response()->json(['error' => 'Sample file not found'], 404);
    }

    public function downloadSampleAttendanceRecord()
    {
        // Define the relative path to the file in the public disk
        $filePath = 'uploads/ASR2.xlsx';

        // Check if the file exists in the public storage disk
        if (Storage::disk('public')->exists($filePath)) {
            // Return the file for download
            return response()->download(
                Storage::disk('public')->path($filePath), // Full path to the file
                'ASR2.xlsx', // Name for the downloaded file
                ['Content-Type' => Storage::disk('public')->mimeType($filePath)] // MIME type
            );
        }

        // Return error if the file does not exist
        return response()->json(['error' => 'Sample file not found'], 404);
    }

    public function downloadPayregSample()
    {
        // Define the relative path to the file in the public disk
        $filePath = 'uploads/PAY_REG_SAMPLE.xlsx';

        // Check if the file exists in the public storage disk
        if (Storage::disk('public')->exists($filePath)) {
            // Return the file for download
            return response()->download(
                Storage::disk('public')->path($filePath), // Full path to the file
                'PAY_REG_SAMPLE.xlsx', // Name for the downloaded file
                ['Content-Type' => Storage::disk('public')->mimeType($filePath)] // MIME type
            );
        }

        // Return error if the file does not exist
        return response()->json(['error' => 'Sample file not found'], 404);
    }
    public function downloadAttendanceregSample()
    {
        // Define the relative path to the file in the public disk
        $filePath = 'uploads/AttendanceRegister.xlsx';

        // Check if the file exists in the public storage disk
        if (Storage::disk('public')->exists($filePath)) {
            // Return the file for download
            return response()->download(
                Storage::disk('public')->path($filePath), // Full path to the file
                'AttendanceRegister.xlsx', // Name for the downloaded file
                ['Content-Type' => Storage::disk('public')->mimeType($filePath)] // MIME type
            );
        }

        // Return error if the file does not exist
        return response()->json(['error' => 'Sample file not found'], 404);
    }
}
