<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmpContactInfo; // Adjust this based on your actual model

class EmpContactInfoController extends Controller
{
   
public function show(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'con_id' => 'required|integer', // Adjust validation rules as necessary
        // Add other validation rules for other fields you may have
    ]);

    // Here, you can create or retrieve the contact info if necessary
    $contactInfo = EmpContactInfo::where('con_id', $validatedData['con_id'])->first();

    // Prepare data for the view
    $data['contact_info'] = $contactInfo;
    $data['page'] = "employees.contact_detail"; // Set your desired view page

    // Return the view with the data
    return view('admin-main-view')->with($data);
}

public function store(Request $request)
{
    // Validate incoming request data
    $validatedData = $request->validate([
        'mobile_number' => 'required|string|min:10|max:10',
        'alternate_mobile_number' => 'nullable|string|min:10|max:10',
        'official_email' => 'required|email|max:255',
        'personal_email' => 'required|email|max:255',
        'work_phone_number' => 'nullable|string|min:10|max:10',
        'con_id' => 'required|integer', // Adjust validation rules as necessary
    ]);

    // Find the record by con_id
    $contactInfo = EmpContactInfo::where('con_id', $validatedData['con_id'])->first();

    if ($contactInfo) {
        // Update the existing record
        $contactInfo->update($validatedData);

        // Redirect back with success message
        return redirect()->route('employee-all-details')->with('success', 'Contact info updated successfully!');
    } else {
        // Redirect back with an error message if no record was found
        return redirect()->route('employee-all-details')->with('error', 'Contact info not found!');
    }
}



    
}
