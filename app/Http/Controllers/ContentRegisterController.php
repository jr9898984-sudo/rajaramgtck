<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContentRegister;


class ContentRegisterController extends Controller
{
    //
    public function index(Request $request)
    {
        $contentRegisters = ContentRegister::all(); // Fetch all content register data
    
        $data = [
            'page' => "contentRegister.content_register_list",
            'contentRegisters' => $contentRegisters // Pass data to the view
        ];
    
        return view('admin-main-view')->with($data);
    }
    
    public function create(Request $request)
    {
        $id = $request->query('id');
    
        if ($id) {
            $content = ContentRegister::where('id', $id)
                ->where('is_active', 1)
                ->first();
    
            $data['content'] = $content;
            $data['edit'] = true;
    
            // Decode header details JSON
            $data['headerDetails'] = json_decode($content->header_details ?? '{}', true);
        } else {
            $data['edit'] = false;
            $data['headerDetails'] = [];
        }
    
        // Fetch unique page names
        $data['pageNames'] = ContentRegister::select('page_name')
            ->distinct()
            ->where('is_active', 1)
            ->get();
    
        $data['page'] = "contentRegister.add_content_register";
        return view('admin-main-view')->with($data);
    }
    

public function storeOrUpdate(Request $request, $id = null)
{
   

    // Validate request
    $request->validate([
        'page_name' => 'required|string|max:255',
        'header_names' => 'required|array',
        'header_details' => 'required|array',
    ]);

    // Fetch existing record if available
    $existingContent = ContentRegister::where('page_name', $request->page_name)->first();
    $oldHeaderDetails = $existingContent ? json_decode($existingContent->header_details, true) : [];

    // Initialize header details with existing values
    $headerDetails = $oldHeaderDetails;
    // dd($request->header_details);

    // Loop through header names and update or add new ones
    foreach ($request->header_names as $index => $header_name) {
        // If the header has a value in the request, add/update it
        if (isset($request->header_details[$header_name])) { 
            $headerDetails[$header_name] = ($request->header_details[$header_name] == 'Yes') ? 'required' : '';
        } else {
            // If no value is provided for the new header (like 'anusha'), set an empty value
            if (!isset($headerDetails[$header_name])) { 
                $headerDetails[$header_name] = '';  // Default value for the new header as an empty string
            }
        }
    }

    // Debugging: Check the final header details before saving
    \Log::info('Final Header Details Before Saving:', $headerDetails);

    // Convert header details to JSON
    $headerDetailsJson = json_encode($headerDetails, JSON_UNESCAPED_SLASHES);

    // Update or create the record in the database
    ContentRegister::updateOrCreate(
        ['page_name' => $request->page_name],
        ['header_details' => $headerDetailsJson]
    );

    return redirect()->route('content-register.index')->with('success', 'Content Register updated successfully!');
}

}
