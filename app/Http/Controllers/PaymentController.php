<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Method to handle bank PDF file download
    public function downloadBankFile($bankAccountNumber)
    {
        // Relative path in the storage/app directory
        $path = Storage::path('BankInfo/bank_' . $bankAccountNumber . '.pdf');
        return response()->file($path);
    }
    
    
    
    
    // Method to handle Aadhaar file download (if needed)
    public function downloadAadhaarFile($aadhaarNumber)
    {
    
           $path = Storage::path('identity_documents/aadhaar_' . $aadhaarNumber . '.pdf');
           return response()->file($path);
    }

        
    // Method to handle Aadhaar file download (if needed)
    public function downloadPanCardFile($pancardNumber)
    {
    
           $path = Storage::path('identity_documents/pan_' . $pancardNumber . '.pdf');
           return response()->file($path);
    }

}
