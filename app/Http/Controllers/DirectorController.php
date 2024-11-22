<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CompanyEntity;
use App\Models\CompanyModel;
use App\Models\Directors;
use Illuminate\Http\Request;

class DirectorController extends Controller
{
    public function index( Request $request)
    {

        // Retrieve all active cities with their associated states using a join
        $data['userDetails'] = session('user_details');
        $data['page'] = "directors.add_directors";
        return view('admin-main-view')->with($data);
    }

    public function create( Request $request)
    {
        $data['page'] = "directors.add_directors";
        $data['entities'] = CompanyEntity::where('company_entity_id')->first();
        return view('admin-main-view')->with($data);
    }
    public function show(string $id)
    {
       
        $data['userDetails'] = session('user_details');
        $data['page'] = "directors.add_directors"; 
        $data['edit'] = $id;
        $data['entities'] = CompanyEntity::where('company_entity_id', $id)->first();
        $director = Directors::where('director_id', $id)->first();

        if (!$director) {
            return redirect()->route('directors.index')->withErrors(['msg' => 'Director not found.']);
        }

        $data['director'] = $director; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
     }
    // public function storeDirectors(Request $request)
    // {
    //     // Validate the incoming request data
    //     $validated = $request->validate([
    //         'director_names' => 'required|min:1',
    //         'director_names.*' => 'required|string',                // Ensure 'director_names' is a non-empty array
    //         'compliance_lead' => 'required|string|max:255',     
    //         'company_entity_id' => 'required',
    //         'dir_date_of_joining'=> 'nullable',
    //         'dir_date_of_joining.*' => 'nullable', 
    //         'dir_last_working_date'=> 'nullable',       // Validate 'compliance_lead'
    //     ]);
    
    //     // Convert the director_names array to a JSON string
    //     // Check if there's a director_id for updating an existing director
    //     if ($request->input('director_id')) {
    //         // Find the existing director by ID and update it
    //         $director = Directors::findOrFail($request->input('director_id'));
    //         $director->update($validated);
    
    //         return redirect('/company-entity')->with('success', 'Director updated successfully.');
    //     } else {
    //         // Create a new director with the validated data
    //         Directors::create($validated + ['is_active' => 1]); // Default active status
    
    //         return redirect('/company-entity')->with('success', 'Director created successfully.');
    //     }
    // }
    public function storeDirectors(Request $request)
{
    // Validate the incoming request data
    $validated = $request->validate([
        'director_names.*' => 'required|string',   // Each director name must be a string
        'compliance_lead' => 'required|string|max:255', // Validate compliance lead
        'company_entity_id' => 'required|integer', // Validate company entity ID
        'dir_date_of_joining.*' => 'required|date', // Each date must be a valid date format
        'dir_last_working_date.*' => 'nullable|date', // Each date must be a valid date format
        'director_id.*' => 'nullable|integer', // Each ID must be an integer
    ]);

    $companyEntityId = $validated['company_entity_id'];
    $complianceLead = $validated['compliance_lead'];
    $directorIds = $request->input('director_id', []); // Optional IDs for updates
    $dateOfJoining = $validated['dir_date_of_joining'] ?? [];
    $lastWorkingDate = $validated['dir_last_working_date'] ?? [];

    foreach ($validated['director_names'] as $index => $directorName) {
        $data = [
            'company_entity_id' => $companyEntityId,
            'director_names' => $directorName,
            'compliance_lead' => $complianceLead,
            'dir_date_of_joining' => $dateOfJoining[$index],
            'dir_last_working_date' => $lastWorkingDate[$index] ?? null,
            'is_active' => 1,
        ];

        if (isset($directorIds[$index]) && $directorIds[$index]) {
            // Update existing director if ID is provided
            $director = Directors::find($directorIds[$index]);
            if ($director) {
                $director->update($data);
            }
        } else {
            // Create a new director
            Directors::create($data);
        }
    }

    return redirect('/company-entity')->with('success', 'Directors saved successfully.');
}


    public function setDirectors($company_entity_id)
    {

        $data['userDetails'] = session('user_details');
        $data['page'] = "directors.add_directors";
        $data['entities'] = CompanyEntity::find($company_entity_id);
        return view('admin-main-view')->with($data);
    }




    

    public function getDirectors($company_entity_id)
    {
        try {
            // Fetch directors for the given company_entity_id
            $directors = Directors::where('company_entity_id', $company_entity_id)->get(['id', 'name']);

            // Check if directors exist
            if ($directors->isEmpty()) {
                return response()->json([
                    'message' => 'No directors found for this company.',
                    'directors' => []
                ], 404);
            }

            // Return directors in JSON format
            return response()->json([
                'message' => 'Directors retrieved successfully.',
                'directors' => $directors
            ], 200);
        } catch (\Exception $e) {
            // Handle exceptions and return error response
            return response()->json([
                'message' => 'An error occurred while fetching directors.',
                'error' => $e->getMessage()
            ], 500);
        }
    }




    public function getstoredirectors($company_entity_id)
    {
        $directors = Directors::where('company_entity_id', $company_entity_id)->get();


        // Return an error if no cities are found for the given state
        if ($directors->isEmpty()) {
            return response()->json(['error' => 'No Directors found.'], 404);
        }

        return response()->json($directors);
    }


    public function destroyDirectors($director_id)
    {
        // Find the director by ID
        $director = Directors::find($director_id);
    
        if ($director) {
            // Check if the director is active
            if ($director->is_active == 1) {
                // Mark the director as inactive (set is_active to 0)
                $director->update(['is_active' => 0]);
                return response()->json(['message' => 'Director marked as inactive successfully']);
            } else {
                // If the director is not active, return an error message
                return response()->json(['message' => 'Director is already inactive and cannot be deleted'], 400);
            }
        }
    
        // If the director is not found
        return response()->json(['message' => 'Director not found'], 404);
    }
    
    
    public function update(Request $request, $id)
    {
    
        // Validate the incoming request data
        $validated = $request->validate([
            'director_names' => 'required|string|max:255',
            'dir_date_of_joining' => 'required|date',
        ]);
    
        // Use the correct syntax to find the director by their ID
        $director = Directors::find($id);
    
        // Check if the director exists
        if ($director) {
            // Update the director's name and joining date
            $director->director_names = $validated['director_names']; // Correct variable name
            $director->dir_date_of_joining = $validated['dir_date_of_joining']; // Correct variable name
            
            // Save the updated director data
            $director->save();
    
            // Return a success response
            return response()->json(['success' => true]);
        }
    
        // If director not found, return a failure response
        return response()->json(['success' => false, 'message' => 'Director not found']);
    }
    
    

}