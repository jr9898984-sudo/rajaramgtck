<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\IdentityInformation;
use App\Models\BankDetail;
use App\Models\EducationDetail;
use App\Models\EmployeePersonalDetail;
use App\Models\Empexperienedetails;


class PaymentController extends Controller
{
    public function downloadBankFile($bankAccountNumber)
    {
        // Fetch payment data based on the bank account number
        $payment_data = BankDetail::where('bank_account_number', $bankAccountNumber)->first();

        // Check if the payment data exists
        if (!$payment_data) {
            return response()->json(['error' => 'Bank account not found'], 404);
        }
    
   
        $bankImagePath = $payment_data->bank_doc_image_path; // Adjust this to the correct column name

        // Use preg_match to extract the file extension
        preg_match('/\.([a-zA-Z0-9]+)$/', $bankImagePath, $matches);
        $extension = isset($matches[1]) ? strtolower($matches[1]) : '';
    
        // Build the full file path
        $filePath = "BankInfo/bank_{$bankAccountNumber}.{$extension}";
    
        // Check if the file exists in storage
        if (Storage::exists($filePath)) {
            // Get the MIME type of the file
            $mimeType = Storage::mimeType($filePath);
            // Return the file for download
            return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
        }
    
        // Return error if no file found with the specified extension
        return response()->json(['error' => 'Bank file not found'], 404);
    }
    
    
    
    // Method to handle Aadhaar file download (if needed)
    public function downloadAadhaarFile($aadhaarNumber)
    {
        // Fetch identity information using the Aadhaar number
        $identityData = IdentityInformation::where('aadhaar_card_number', $aadhaarNumber)->first();
    
        if (!$identityData) {
            return response()->json(['error' => 'Aadhaar not found'], 404);
        }
    
        // Access the pdf_image_path property
        $adharImagePath = $identityData->adhar_image_path;
    
        // Use preg_match to extract the file extension
        preg_match('/\.([a-zA-Z0-9]+)$/', $adharImagePath, $matches);
        $extension = isset($matches[1]) ? strtolower($matches[1]) : '';
    
        // Build the full file path
        $filePath = "identity_documents/aadhaar_{$aadhaarNumber}.{$extension}";
    
        // Check if the file exists
        if (Storage::exists($filePath)) {
            $mimeType = Storage::mimeType($filePath);
            return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
        }
    
        // Return error if no file found with the specified extension
        return response()->json(['error' => 'Aadhaar file not found'], 404);
    }
    

    public function downloadPanCardFile($pancardNumber)
    {
        // Fetch identity information using the PAN card number
        $identityData = IdentityInformation::where('pan_card_number', $pancardNumber)->first();
    
        if (!$identityData) {
            return response()->json(['error' => 'PAN card not found'], 404);
        }
    
        // Access the pdf_image_path property
        $pdfImagePath = $identityData->pdf_image_path;
    
        // Use preg_match to extract the file extension
        preg_match('/\.([a-zA-Z0-9]+)$/', $pdfImagePath, $matches);
        $extension = isset($matches[1]) ? strtolower($matches[1]) : '';
    
        // Build the full file path
        $filePath = "identity_documents/pan_{$pancardNumber}.{$extension}";
    
        // Check if the file exists
        if (Storage::exists($filePath)) {
            $mimeType = Storage::mimeType($filePath);
            return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
        }
    
        // Return error if no file found with the specified extension
        return response()->json(['error' => 'PAN card file not found'], 404);
    }

        

    
    public function downloadHandicappedFile($emp_per_id)
{
    // Fetch the employee record using the ID
    $employeeData = EmployeePersonalDetail::where('emp_per_id', $emp_per_id)->first();

    if (!$employeeData) {
        return response()->json(['error' => 'Employee not found'], 404);
    }

    // Access the handicapped file path property
    $handicappedFilePath = $employeeData->handicapped_doc_image_path;

    // Use preg_match to extract the file extension
    preg_match('/\.([a-zA-Z0-9]+)$/', $handicappedFilePath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';

    // Build the full file path
    $filePath = "Handicapped document/handicapped_{$employeeData->first_name}.{$extension}";
    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }

    // Return error if no file found
    return response()->json(['error' => 'Handicapped document not found'], 404);
}

public function downloadEducationFile($education_id)
{
    // Fetch the education record using the ID
    $educationData = EducationDetail::where('education_id', $education_id)->first();

    if (!$educationData) {
        return response()->json(['error' => 'Education record not found'], 404);
    }

    // Access the education document file path property
    $educationFilePath = $educationData->education_doc_path;

    // Use preg_match to extract the file extension
    preg_match('/\.([a-zA-Z0-9]+)$/', $educationFilePath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';

    // Build the full file path
    $filePath = "Education_Document/education_{$educationData->degree_name}.{$extension}";

    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }

    // Return error if no file found
    return response()->json(['error' => 'Education document not found'], 404);
}

public function downloadExpFile($companyName)
        {
            // Fetch experience details using the company name
            $expData = Empexperienedetails::where('company_name', $companyName)->first();

            if (!$expData) {
                return response()->json(['error' => 'Experience document not found'], 404);
            }

            // Access the file path from the database
            $pdfImagePath = $expData->exp_doc_path;

            if (!$pdfImagePath) {
                return response()->json(['error' => 'No document available for this company'], 404);
            }

            // Build the full file path
            $filePath = "experience_documents/{$pdfImagePath}";

            // Check if the file exists
            if (Storage::exists($filePath)) {
                $mimeType = Storage::mimeType($filePath);
                return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
            }

            // Return error if no file is found
            return response()->json(['error' => 'Experience file not found'], 404);
        }
    
}