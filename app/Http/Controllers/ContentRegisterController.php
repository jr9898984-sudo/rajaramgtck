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
    // dd($request->all());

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

    foreach ($request->header_names as $index => $header_name) {
        // Check in both header_details and header_details_new_X fields
        $value = $request->header_details[$index] ?? $request->input("header_details_new_{$index}") ?? null;
    
        // Assign "required" if Yes, otherwise set an empty string
        if ($value !== null) {
            $headerDetails[$header_name] = ($value === 'Yes') ? 'required' : '';
        } else {
            $headerDetails[$header_name] = ''; // Default empty string
        }
    }
    
    // Debugging: Check final array before saving
    // dd($headerDetails);
    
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
