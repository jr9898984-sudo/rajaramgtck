<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function downloadBankFile($bankAccountNumber)
    {
        // Define possible file extensions
        $extensions = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        
        // Loop through each extension to find an existing file
        foreach ($extensions as $extension) {
            $path = Storage::path("BankInfo/bank_{$bankAccountNumber}.{$extension}");
            
            // Check if the file with the current extension exists
            if (Storage::exists("BankInfo/bank_{$bankAccountNumber}.{$extension}")) {
                $mimeType = Storage::mimeType("BankInfo/bank_{$bankAccountNumber}.{$extension}");
                return response()->file($path, ['Content-Type' => $mimeType]);
            }
        }
    
        // Return error if no file found with any of the specified extensions
        return response()->json(['error' => 'File not found'], 404);
    }
    
    
    
    // Method to handle Aadhaar file download (if needed)
    public function downloadAadhaarFile($aadhaarNumber)
    {
        // Define possible file extensions for Aadhaar
        $extensions = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        
        // Loop through each extension to find an existing Aadhaar file
        foreach ($extensions as $extension) {
            $path = Storage::path("identity_documents/aadhaar_{$aadhaarNumber}.{$extension}");
            
            // Check if the file with the current extension exists
            if (Storage::exists("identity_documents/aadhaar_{$aadhaarNumber}.{$extension}")) {
                $mimeType = Storage::mimeType("identity_documents/aadhaar_{$aadhaarNumber}.{$extension}");
                return response()->file($path, ['Content-Type' => $mimeType]);
            }
        }
        
        // Return error if no file found with any of the specified extensions
        return response()->json(['error' => 'Aadhaar file not found'], 404);
    }

// Method to handle PAN card file download (if needed)
    public function downloadPanCardFile($pancardNumber)
    {
        // Define possible file extensions for PAN card
        $extensions = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        
        // Loop through each extension to find an existing PAN card file
        foreach ($extensions as $extension) {
            $path = Storage::path("identity_documents/pan_{$pancardNumber}.{$extension}");
            
            // Check if the file with the current extension exists
            if (Storage::exists("identity_documents/pan_{$pancardNumber}.{$extension}")) {
                $mimeType = Storage::mimeType("identity_documents/pan_{$pancardNumber}.{$extension}");
                return response()->file($path, ['Content-Type' => $mimeType]);
            }
        }
        
        // Return error if no file found with any of the specified extensions
        return response()->json(['error' => 'PAN card file not found'], 404);
    }

}
