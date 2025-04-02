<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContentRegister;


class ContentRegisterController extends Controller
{
    //
    public function index(Request $request)
    {
        $contentRegisters = ContentRegister::where('is_active', 1)->get(); // Fetch only active records
    
        $data = [
            'page' => "contentRegister.content_register_list",
            'contentRegisters' => $contentRegisters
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
    // public function storeOrUpdate(Request $request, $id = null)
    // {
    //     $request->validate([
    //         'page_name' => 'required|string|max:255',
    //         'header_names' => 'required|array',
    //         'header_details' => 'required|array',
    //     ]);
    
    //     $existingContent = ContentRegister::where('page_name', $request->page_name)->first();
    
    //     $headersToRemove = $request->input('headers_to_remove', []);
    
    //     if ($existingContent) {
    //         $oldHeaderDetails = json_decode($existingContent->header_details, true) ?? [];
    
    //         // Remove deleted headers
    //         foreach ($headersToRemove as $headerToRemove) {
    //             unset($oldHeaderDetails[$headerToRemove]);
    //         }
    
    //         // Merge new headers
    //         foreach ($request->header_names as $index => $header_name) {
    //             $value = $request->header_details[$index] ?? null;
    //             $oldHeaderDetails[$header_name] = ($value === 'Yes') ? 'required' : '';
    //         }
    
    //         $existingContent->update(['header_details' => json_encode($oldHeaderDetails, JSON_UNESCAPED_SLASHES)]);
    //     } else {
    //         $headerDetails = [];
    //         foreach ($request->header_names as $index => $header_name) {
    //             $value = $request->header_details[$index] ?? null;
    //             $headerDetails[$header_name] = ($value === 'Yes') ? 'required' : '';
    //         }
    
    //         ContentRegister::create([
    //             'page_name' => $request->page_name,
    //             'header_details' => json_encode($headerDetails, JSON_UNESCAPED_SLASHES),
    //         ]);
    //     }
    
    //     return redirect()->route('content-register.index')->with('success', 'Content Register updated successfully!');
    // }
  
    
    
//     public function storeOrUpdate(Request $request, $id = null)
// {
//     $request->validate([
//         'page_name' => 'required|string|max:255',
//         'header_names' => 'required|array',
//         'header_details' => 'required|array',
//     ]);

//     $existingContent = ContentRegister::where('page_name', $request->page_name)->first();
//     $headersToRemove = $request->input('headers_to_remove', []);

//     if ($existingContent) {
//         $oldHeaderDetails = json_decode($existingContent->header_details, true) ?? [];
 
//         // Create a new array to store updated headers
//         $updatedHeaders = [];
// // dd($updatedHeaders);
//         foreach ($request->header_names as $index => $newHeaderName) {
//             $oldHeaderName = $request->old_header_names[$index] ?? null; // Get old header name from hidden field
//             $value = $request->header_details[$index] ?? null;
//             $requiredValue = ($value === 'Yes') ? 'required' : '';

//             if ($oldHeaderName && isset($oldHeaderDetails[$oldHeaderName])) {
//                 // If header name is changed, rename it in the existing array
//                 unset($oldHeaderDetails[$oldHeaderName]);
//             }

//             // Update or add header with the new name
//             $updatedHeaders[$newHeaderName] = $requiredValue;
//         }

//         // Remove deleted headers
//         foreach ($headersToRemove as $headerToRemove) {
//             unset($updatedHeaders[$headerToRemove]);
//         }

//         $existingContent->update(['header_details' => json_encode($updatedHeaders, JSON_UNESCAPED_SLASHES)]);
//     } else {
//         // Handling new entries
//         $headerDetails = [];
//         foreach ($request->header_names as $index => $header_name) {
//             $value = $request->header_details[$index] ?? null;
//             $headerDetails[$header_name] = ($value === 'Yes') ? 'required' : '';
//         }

//         ContentRegister::create([
//             'page_name' => $request->page_name,
//             'header_details' => json_encode($headerDetails, JSON_UNESCAPED_SLASHES),
//         ]);
//     }

//     return redirect()->route('content-register.index')->with('success', 'Content Register updated successfully!');
// }
public function storeOrUpdate(Request $request, $id = null)
{
    $request->validate([
        'page_name' => 'required|string|max:255',
        'header_names' => 'required|array',
        'header_details' => 'required|array',
    ]);

    $existingContent = ContentRegister::where('page_name', $request->page_name)->first();
    $headersToRemove = $request->input('headers_to_remove', []);

    if ($existingContent) {
        $oldHeaderDetails = json_decode($existingContent->header_details, true) ?? [];

        // Call function to update or add headers correctly
        $updatedHeaderDetails = $this->updateOrAddHeaders($oldHeaderDetails, $request->header_names, $request->header_details, $request->old_header_names, $headersToRemove);

        // Update existing content
        $existingContent->update(['header_details' => json_encode($updatedHeaderDetails, JSON_UNESCAPED_SLASHES)]);
    } else {
        // Handling new entries
        $headerDetails = [];
        foreach ($request->header_names as $index => $header_name) {
            $value = $request->header_details[$index] ?? null;
            $headerDetails[$header_name] = ($value === 'Yes') ? 'required' : '';
        }

        ContentRegister::create([
            'page_name' => $request->page_name,
            'header_details' => json_encode($headerDetails, JSON_UNESCAPED_SLASHES),
        ]);
    }

    return redirect()->route('content-register.index')->with('success', 'Content Register updated successfully!');
}
private function updateOrAddHeaders($existingHeaders, $newHeaders, $headerDetails, $oldHeaders, $headersToRemove)
{
    $updatedHeaders = [];

    foreach ($newHeaders as $index => $newHeaderName) {
        $oldHeaderName = $oldHeaders[$index] ?? null; 
        $value = $headerDetails[$index] ?? null;
        $requiredValue = ($value === 'Yes') ? 'required' : '';

        if ($oldHeaderName && isset($existingHeaders[$oldHeaderName])) {
            // If the header name changed, update it instead of adding
            if ($oldHeaderName !== $newHeaderName) {
                unset($existingHeaders[$oldHeaderName]); // Remove old name
            }
        }

        // Ensure only the updated header is stored
        $updatedHeaders[$newHeaderName] = $requiredValue;
    }

    // Remove headers that are marked for deletion
    foreach ($headersToRemove as $headerToRemove) {
        unset($updatedHeaders[$headerToRemove]);
    }

    return $updatedHeaders; // Return array instead of JSON encoding here
}

    public function destroy($content)
    {
        try {
            // Find the leave policy by ID
            $content = ContentRegister::findOrFail($content);
    
            // Check if the policy is already inactive
            if ($content->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('content-register.index')->with('success', 'The content-register is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $content->is_active = 0;
            $content->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('content-register.index')->with('success', 'The record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('content-register.index')->with('error', ' content-register record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('content-register.index')->with('error', ' content-register error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('content-register.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
}
