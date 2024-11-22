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
    public function storeDirectors(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'director_names' => 'required|array|min:1',                // Ensure 'director_names' is a non-empty array
            'compliance_lead' => 'required|string|max:255',     
            'company_entity_id' => 'required'       // Validate 'compliance_lead'
        ]);
    
        // Convert the director_names array to a JSON string
        $validated['director_names'] = json_encode($request->input('director_names'));
    
        // Check if there's a director_id for updating an existing director
        if ($request->input('director_id')) {
            // Find the existing director by ID and update it
            $director = Directors::findOrFail($request->input('director_id'));
            $director->update($validated);
    
            return redirect('/company-entity')->with('success', 'Director updated successfully.');
        } else {
            // Create a new director with the validated data
            Directors::create($validated + ['is_active' => 1]); // Default active status
    
            return redirect('/company-entity')->with('success', 'Director created successfully.');
        }
    }
    

    public function setDirectors($company_entity_id){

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
            return response()->json(['error' => 'No cities found for this state.'], 404);
        }

        return response()->json($directors);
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
            return response()->json(['error' => 'No cities found for this state.'], 404);
        }

        return response()->json($directors);
    }

    

}
