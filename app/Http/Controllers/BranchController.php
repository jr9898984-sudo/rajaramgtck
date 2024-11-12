<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BranchEntity;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;

use App\Models\State;
use App\Models\City;
use App\Models\Zone;
use App\Models\Tracker;
use App\Models\ServiceType;

class BranchController extends Controller
{public function index()
    {
        $userDetails = session('user_details');
        $data['page'] = "branch.branch_list";
    
        // Fetch active companies
        $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
        
        // Fetch all active entities
        $data['entities'] = CompanyEntity::select('company_entity_id', 'entity_name')->where('is_active', 1)->get();
        
        // Check if 'company_entity_id' is provided in the request
        if (isset($_GET['company_entity_id'])) {
            // Fetch branch entities based on the given company entity id

            //for zero recors predeifnd selected
            $data['companies_id_selected'] = CompanyEntity::where('company_entity_id', $_GET['company_entity_id'])->first();

            $data['brachentity'] = BranchEntity::select(['company_branch.*', 'company_entity.company_id'])
                ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
                ->where('company_branch.company_entity_id', $_GET['company_entity_id'])
                ->where('company_branch.is_active', 1)
                ->where('company_entity.is_active', 1)
                ->get();
              
    
            // Check if branch entities were found and update entities based on company id
            if ($data['brachentity']->isNotEmpty()) {
                $data['entities'] = CompanyEntity::select(['company_entity_id', 'entity_name'])
                    ->where('company_id', $data['brachentity'][0]->company_id)
                    ->where('is_active', 1)
                    ->get();
                    
            } else {
             

            }
        } else {
            // Fetch all active branch entities when no company_entity_id is provided
            $data['brachentity'] = BranchEntity::select(['company_branch.*', 'company_entity.company_id'])
                ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
                ->where('company_branch.is_active', 1)
                ->where('company_entity.is_active', 1)
                ->get();
        }
    
        return view('admin-main-view')->with($data);
    }
    
    public function create()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "branch.add_branch";
        $data['companies'] = CompanyModel::where('is_active', 1)->get();
        $data['states'] = State::select('id as state_id', 'state_name')->get();
        $data['servicetype'] = ServiceType::all()->where('is_active',1);

        // Initialize cities as an empty array
        return view('admin-main-view')->with($data);
    }
            

    public function store(Request $request)
    {
            // Validate the incoming request
            $validated = $request->validate([
                'company_id' => 'required|integer',
                'company_entity_id' => 'required|integer',
                'branch_name' => 'required|string',
                'branch_city_id' => 'required|exists:cityes,id',
                'branch_state_id' => 'required|exists:states,id',  // Ensure the state exists in the states table
                'branch_address' => 'required|string',
                'commencement_date' => 'required|date',
                'branch_category_id' => 'required|integer',
                'location_code' => 'required|string',
            ]);
            try {

            // Check if a branch entity id is provided for updating an existing branch
            if ($request->has('branch_entity_id') && $request->branch_entity_id) {
                // Update existing branch
                $branch = BranchEntity::findOrFail($request->branch_entity_id);
                $branch->update($validated);
    
                $action = 'UPDATED';
                $message = 'Branch Entity has been updated successfully.';
            } else {
                // Create new branch entity
                $branch = BranchEntity::create($validated);
    
                $action = 'ADDED';
                $message = 'Branch Entity has been added successfully.';
            }
    
            // Log the action in the Tracker model
            $insertedId = $branch->branch_entity_id;
            $user_id = $request->user_id; // Get the user ID from the request
            $module = 'Branch'; // Define the module
            $details = [
                'message' => $action === 'ADDED' ? 'Branch added' : 'Branch updated',
                'branch_name' => $branch->branch_name,
                'branch_id' => $insertedId,
                'user_id' => $user_id,
                'timestamp' => now()->toString(),
            ];
    
            Tracker::create([
                'action' => $action,
                'model' => $module,
                'record_id' => $insertedId,
                'user_id' => $user_id,
                'details' => json_encode($details),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            // Redirect with success message
            return redirect('/branch')->with('success', $message);
    
        } catch (QueryException $e) {
            Log::error('Database Query Error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'An unexpected database error occurred.']);
        } catch (\Exception $e) {
            Log::error('General Error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred.']);
        }
    }
    

    public function view()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "branch.view_branch";
        $data['companies'] = CompanyModel::where('status', 1)->get();
        $data['brachentity'] = BranchEntity::all();
        return view('admin-main-view')->with($data);
    }
    public function getCompanyEntities($company_id)
    {
        $entities = CompanyEntity::where('company_id', $company_id)->get();
        return response()->json($entities);
    }
   

    
     public function show(string $id)
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "branch.add_branch";
        $data['edit'] = 1;
    
        // Get the list of all states for dropdown
        $data['states'] = State::select('id as state_id', 'state_name')->get();
    
        // Get active service types for dropdown
        $data['servicetype'] = ServiceType::where('is_active', 1)->get();
         
        // Get the list of companies for dropdown
        
        $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name','asc')->get();

        // Fetch branch details with the necessary joins
       
            $data['branchData'] = BranchEntity::select(['company_branch.*', 'company.company_name', 'states.state_name', 'cityes.city_name','company_entity.entity_name','service_types.service_type_name'])
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->join('company', 'company.company_id', '=', 'company_entity.company_id')
            ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
            ->join('cityes', 'cityes.id', '=', 'company_branch.branch_city_id') // Use correct table name
            ->join('service_types', 'service_types.service_type_id', '=', 'company_branch.branch_category_id') 
            ->where('branch_entity_id', $id)
            ->first();
    
        // Check if branch data exists
        if (!$data['branchData']) {
            return redirect()->back()->withErrors(['Branch not found.']);
        }
        // dd($data['branchData']);
        // Fetch the list of entities for the selected company
       $data['entities'] = CompanyEntity::select('company_entity_id', 'entity_name')->get();


        // Fetch cities based on the selected state
        $data['cities'] = City::select('id', 'city_name')
            ->where('state_id', $data['branchData']->branch_state_id)
            ->get();
    
        // Return the view with the data
        return view('admin-main-view')->with($data);
    }
    


    public function createBranch()
    {
        // Fetch the companies and states
        $companies = CompanyModel::all();
        $states = State::select('id as state_id', 'state_name', 'zone_id')->get(); // Fetching state_id, state_name, and zone_id

        // Pass the data to the view
        return view('branch.create', compact('companies', 'states'));
    }
    public function edit($id)
    {
        $data['branchData'] = BranchEntity::findOrFail($id);
        $data['companies'] = CompanyModel::where('status', 1)->get();
        $data['states'] = State::select('id as state_id', 'state_name')->get(); // Fetching the states
        $data['cities'] = City::select('id as city_id', 'city_name')->get();
        $data['servicetype'] = ServiceType::select('id as service_type_id', 'service_type_name')->get();

        $data['page'] = "branch.edit_branch";

        return view('admin-main-view')->with($data);
    }
    public function getCities($state_id)
    {
        $cities = City::where('state_id', $state_id)->get(['id as city_id', 'city_name']);
        return response()->json($cities);
    }
    public function showUploadForm()
    {
        $data['page'] = "branch.upload_branch";
        $data['companies'] = CompanyModel::where('status', 1)->get();
        return view('admin-main-view')->with($data);
    }
    public function getBranches($entityId)
    {
        // Fetch branches associated with the given entity ID
        $branches = BranchEntity::where('company_entity_id', $entityId)->get();

        // Return branches as a JSON response
        return response()->json($branches);
    }

   
    public function showCompanyEntity($id)
{
    // Set the view page
    $data['page'] = "branch.view_branches";

    // Fetch all states for dropdown
    $data['states'] = State::select('id as state_id', 'state_name')->get();

    // Fetch active service types
    $data['servicetype'] = ServiceType::where('is_active', 1)->get();

    // Fetch active companies
    $data['companies'] = CompanyModel::where('status', 1)->get();

    // Retrieve branch data with joins
    $data['branchData'] = BranchEntity::select(['company_branch.*', 'company.company_name', 'states.state_name', 'cityes.city_name','company_entity.entity_name','service_types.service_type_name'])
        ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
        ->join('company', 'company.company_id', '=', 'company_entity.company_id')
        ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
        ->join('cityes', 'cityes.id', '=', 'company_branch.branch_city_id') // Use correct table name
        ->join('service_types', 'service_types.service_type_id', '=', 'company_branch.branch_category_id') 
        ->where('branch_entity_id', $id)
        ->first();

    // Check if branch data exists
    if (!$data['branchData']) {
        return redirect()->back()->withErrors(['Branch not found.']);
    }

    // Retrieve associated entities
    $data['entities'] = CompanyEntity::select(['company_entity_id', 'entity_name'])
        ->where('company_id', $data['branchData']->company_id)
        ->get();

    // Fetch cities based on the branch's state
    $data['cities'] = City::select(['id', 'city_name'])
        ->where('state_id', $data['branchData']->branch_state_id)
        ->get();

    // Render the view with data
    return view('admin-main-view')->with($data);
}

    // public function destroy(Request $request, string $id)
    // {   
    //     // Attempt to find the company by its ID and check if it is active
    //     $branchEntity = BranchEntity::where('branch_entity_id', $id)->where('is_active', 1)->first();
    
    //     if ($branchEntity) {
    //         // Update the is_active status to 0 to deactivate the company
    //         $branchEntity->update(['is_active' => 0]);
    
    //         // Get necessary details for logging
    //         $user_id = $request->user()->id; // Get the user ID from the authenticated user
    //         $action = 'DELETED'; // Define the action
    //         $module = 'EntityBranch'; // Define the module
    
    //         // Prepare details for logging
    //         $details = [
    //             'message' => 'Entity Branch deactivated', // Change to deactivated for clarity
    //             'branch_name' => $branchEntity->branch_name,
    //             'branch_id' => $branchEntity->branch_entity_id , // Use the correct variable
    //             'deactivated_by' => $user_id, // Record who deactivated the company
    //             'timestamp' => now()->toString(),
    //         ];
    
    //         // Log the action in the Tracker model
    //         Tracker::create([
    //             'action' => $action,        // Set the action
    //             'model' => $module,         // Set the module name
    //             'record_id' => $branchEntity->branch_entity_id, // Set the ID of the deactivated company
    //             'user_id' => $user_id,      // Set the user ID who performed the action
    //             'details' => json_encode($details), // Convert details to JSON
    //             'created_at' => now(),      // Timestamp for when the action was logged
    //             'updated_at' => now(),      // Timestamp for when the action was logged
    //         ]);
    
    //         return redirect()->route('branch.index')->with('success', 'Entity Branch deactivated successfully.');
    //     }
    
    //     // Redirect with an error message if the company is not found or already inactive
    //     return redirect()->route('branch.index')->with('error', 'Entity Branch not found or already deactivated.');
    // }

    public function deleteBranch($branch_entity_id)
{
    try {
        // Query to check if the company exists
        $branch = BranchEntity::findOrFail($branch_entity_id); // Assuming you have a Company model

        // Check if the company is already inactive
        if ($branch->is_active == 0) {
            return response()->json([
                'success' => false,
                'message' => 'The Entity Branch is already inactive.'
            ], 400);
        }

        // Mark the company as inactive
        $branch->is_active = 0;
        $branch->save();

        // Respond with success message
        return response()->json([
            'success' => true,
            'message' => 'The Branch has been marked as inactive successfully.'
        ]);
        
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'branch not found.'
        ], 404);
    } catch (\Illuminate\Database\QueryException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ], 500);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred: ' . $e->getMessage()
        ], 500);
    }
}
    
    
    
    }





