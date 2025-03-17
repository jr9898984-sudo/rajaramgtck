<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\CompanyEntity;
use App\Models\BranchEntity;


class EntityDocController extends Controller{

public function downloadEntityPanDocument($panCardNumber) 
{
    // Fetch the PAN document information using the pan_card_number
    $companyEntityData = CompanyEntity::where('pan', $panCardNumber)->first();

    if (!$companyEntityData) {
        return response()->json(['error' => 'PAN document not found'], 404);
    }

    // Access the pan_doc_path property (make sure this contains the relative path in storage)
    $panDocPath = $companyEntityData->pan_doc_path;
    
    // Use preg_match to extract the file extension
    preg_match('/\.([a-zA-Z0-9]+)$/', $panDocPath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';
    
    // Build the relative file path within the storage folder
    $filePath = "panInfo/pan_{$panCardNumber}.{$extension}";
    

    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }

    // Return error if no file found with the specified extension
    return response()->json(['error' => 'PAN document file not found'], 404);
}



public function downloadEntityPfDocument($pfCodeNumber)
{
    // Fetch the PF document information using the pf_code_number
    $companyEntityData = CompanyEntity::where('pf_code_number', $pfCodeNumber)->first();

    if (!$companyEntityData) {
        return response()->json(['error' => 'PF document not found'], 404);
    }

    // Access the pf_doc_path property (make sure this contains the relative path in storage)
    $pfDocPath = $companyEntityData->pf_doc_path;

    // Use preg_match to extract the file extension
    preg_match('/\.([a-zA-Z0-9]+)$/', $pfDocPath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';

    // Build the relative file path within the storage folder
    $filePath = "pfInfo/pf_{$pfCodeNumber}.{$extension}";

    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }

    // Return error if no file found with the specified extension
    return response()->json(['error' => 'PF document file not found'], 404);
}

public function downloadEntityEsicDocument($esicNumber)
{
    // Fetch the ESIC document information using the esic_number
    $companyEntityData = CompanyEntity::where('esic_number', $esicNumber)->first();

    if (!$companyEntityData) {
        return response()->json(['error' => 'ESIC document not found'], 404);
    }

    // Access the esic_doc_path property (make sure this contains the relative path in storage)
    $esicDocPath = $companyEntityData->esic_doc_path;

    // Use preg_match to extract the file extension
    preg_match('/\.([a-zA-Z0-9]+)$/', $esicDocPath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';

    // Build the relative file path within the storage folder
    $filePath = "esicInfo/esic_{$esicNumber}.{$extension}";

    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }

    // Return error if no file found with the specified extension
    return response()->json(['error' => 'ESIC document file not found'], 404);
}


public function downloadEntityGstDocument($gstNumber)
{
    // Fetch the GST document information using the gst_number
    $companyEntityData = CompanyEntity::where('gst_number', $gstNumber)->first();


    if (!$companyEntityData) {
        return response()->json(['error' => 'GST document not found'], 404);
    }

    // Access the gst_doc_path property (make sure this contains the relative path in storage)
    $gstDocPath = $companyEntityData->gst_doc_path;

    // Use preg_match to extract the file extension
    preg_match('/\.([a-zA-Z0-9]+)$/', $gstDocPath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';

    // Build the relative file path within the storage folder
    $filePath = "gstInfo/gst_{$gstNumber}.{$extension}";

    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }

    // Return error if no file found with the specified extension
    return response()->json(['error' => 'GST document file not found'], 404);
}
public function downloadEntityIncorporationDocument($incorporationDocPath)
{
    // Fetch the company entity data using the incorporation document path
    $companyEntityData = CompanyEntity::where('entity_name', $incorporationDocPath)->first();
    if (!$companyEntityData) {
        return response()->json(['error' => 'Incorporation document not found'], 404);
    }

    // Access the incorporation certificate path property
    $incorporationDocPath = $companyEntityData->incorporation_certificate_path;


    // Use preg_match to extract the file extension (if needed)
    preg_match('/\.([a-zA-Z0-9]+)$/', $incorporationDocPath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';

    // Build the relative file path within the storage folder
    $filePath = "incorporationInfo/incorporation_{$companyEntityData->entity_name}.{$extension}";
    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }

    // Return error if the file doesn't exist
    return response()->json(['error' => 'Incorporation document file not found'], 404);
}

public function downloadBranchPtDocument($ptNumber)
{
    // Fetch the GST document information using the gst_number
    $branchData = BranchEntity::where('pt_number', $ptNumber)->first();
    
    if (!$branchData) {
        return response()->json(['error' => 'PT document not found'], 404);
    }

    // Access the gst_doc_path property (make sure this contains the relative path in storage)
    $ptDocPath = $branchData->pt_doc_path;
    // Use preg_match to extract the file extension
    preg_match('/\.([a-zA-Z0-9]+)$/', $ptDocPath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';

    // Build the relative file path within the storage folder
    $filePath = "ptInfo/pt_{$ptNumber}.{$extension}";
    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }

    // Return error if no file found with the specified extension
    return response()->json(['error' => 'PT document file not found'], 404);
}

public function downloadBranchLwfDocument($lwfNumber)
{   
    // Fetch the GST document information using the gst_number
    $branchData = BranchEntity::where('lwf_number', $lwfNumber)->first();
    
    if (!$branchData) {
        return response()->json(['error' => 'LWF document not found'], 404);
    }

    // Access the gst_doc_path property (make sure this contains the relative path in storage)
    $lwfDocPath = $branchData->lwf_doc_path;
    
    // Use preg_match to extract the file extension
    preg_match('/\.([a-zA-Z0-9]+)$/', $lwfDocPath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';
    
    // Build the relative file path within the storage folder
    $filePath = "lwfInfo/lwf_{$lwfNumber}.{$extension}";
    
    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }

    // Return error if no file found with the specified extension
    return response()->json(['error' => 'LWF document file not found'], 404);
}

public function downloadBranchSeDocument($regDateNumber)
{   
    // Fetch the GST document information using the gst_number
    $branchData = BranchEntity::where('registration_date', $regDateNumber)->first();
    if (!$branchData) {
        return response()->json(['error' => 'Shop & Establishment document not found'], 404);
    }

    // Access the gst_doc_path property (make sure this contains the relative path in storage)
    $seDocPath = $branchData->se_doc_path;
    
    // Use preg_match to extract the file extension
    preg_match('/\.([a-zA-Z0-9]+)$/', $seDocPath, $matches);
    $extension = isset($matches[1]) ? strtolower($matches[1]) : '';
    
    // Build the relative file path within the storage folder
    $filePath = "seInfo/se_{$regDateNumber}.{$extension}";
    // Check if the file exists
    if (Storage::exists($filePath)) {
        $mimeType = Storage::mimeType($filePath);
        return response()->file(Storage::path($filePath), ['Content-Type' => $mimeType]);
    }
    // Return error if no file found with the specified extension
    return response()->json(['error' => 'Shop & Establishment document file not found'], 404);
}


}
