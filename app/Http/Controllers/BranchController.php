<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\BranchEntity;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;

use App\Models\State;
use App\Models\City;
use App\Models\Zone;
use App\Models\Tracker;
use App\Models\ServiceType;
use Illuminate\Support\Facades\DB;



use App\Http\Controllers\CompanyHierarchyController;


class BranchController extends Controller
{

    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    
    public function index(Request $request)
    {
        $companyEntityId = $_GET['company_entity_id'] ?? null;

        // Dump the value and stop the script
        // Initialize data array and get company hierarchy
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['page'] = "branch.branch_list";
        $userDetails = session('user_details');
    
        // Fetch all active entities for dropdown
        $data['entities'] = CompanyEntity::select('company_entity_id', 'entity_name')->where('is_active', 1)->get();
    
        // Initialize query for branch entities
        $branchQuery = BranchEntity::select(['company_branch.*', 'company_entity.company_id','company_entity.entity_name','company.company_name'])
        ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
        ->join('company', 'company_entity.company_id', '=', 'company.company_id')
        ->where('company_branch.is_active', 1)
        ->where('company_entity.is_active', 1)
        ->where('company.is_active', 1)
        ->when(isset($companyEntityId), function ($query) use ($companyEntityId) {
            return $query->where('company_branch.company_entity_id', $companyEntityId);
        });
        // Apply filters based on request parameters
        if ($request->has('company') && !empty($request->company)) {
            $branchQuery->where('company_entity.company_id', $request->company);
    
            // Update entities dropdown based on selected company
            $data['entities'] = CompanyEntity::select('company_entity_id', 'entity_name')
                ->where('company_id', $request->company)
                ->where('is_active', 1)
                ->get();
        }
    
        if ($request->has('entity') && !empty($request->entity)) {
            $branchQuery->where('company_branch.company_entity_id', $request->entity);
        }
    
        // Execute the query and get branch entities
        $data['brachentity'] = $branchQuery->get();
    
        // Preserve selected company and entity for dropdowns
        $data['selectedCompany'] = $request->company ?? null;
        $data['selectedEntity'] = $request->entity ?? null;
    
        return view('admin-main-view')->with($data);
    }
    
    public function create()
    {

        $data['userDetails'] = session('user_details');
        $data['page'] = "branch.add_branch";
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $data['states'] = State::select('id as state_id', 'state_name')->get();
        $data['servicetype'] = ServiceType::all()->where('is_active',1);

        $data['cities'] = City::select('id', 'city_name')->get();

        if (isset($_GET['company_entity_id'])) {
            $companyEntityId = $_GET['company_entity_id'];

            // Fetch the company entity based on company_entity_id and ensure it's active
            $companyEntity = CompanyEntity::where('company_entity_id', $companyEntityId) ->where('is_active', 1) ->first(); // Using first() to get a single record

            if ($companyEntity) {
                // Fetch the related companies based on the company_id from the company entity and ensure they are active
                $data['companydetailsData'] = CompanyModel::where('company_id', $companyEntity->company_id)
                                                   ->where('is_active', 1)
                                                   ->get(); // Fetch all companies that match the conditions

                // Optional: You can dump the $data['companyData'] to debug
                // dd($data['companyData']);
            }

        }

        // Initialize cities as an empty array
        return view('admin-main-view')->with($data);
    }
  

    public function store(Request $request)
    {
        // Determine if this is an update operation
        $isUpdate = $request->has('branch_entity_id') && $request->branch_entity_id;
    
        // Validate the incoming request
        $validated = $request->merge([
            'company_id' => $request->input('company'),
            'company_entity_id' => $request->input('entity'),
        ])->validate([
            'company_id' => 'required|integer',
            'company_entity_id' => 'required|integer',
            'branch_name' => 'required|string',
            'branch_city_id' => 'required|exists:cityes,id',
            'branch_state_id' => 'required|exists:states,id',
            'branch_address' => 'required|string',
            'commencement_date' => 'required|date',
            'branch_category_id' => 'required|integer',
            'location_code' => 'required|string',
            'reg_no' => 'required|string',
            'emp_name' => 'required|string',
            'mobile_number' => 'required|string',
            'Emp_mail' => 'required|string',
            'registration_date' => 'required|date',
            'branch_manager' => 'required|string',
            'lwf_number' => 'nullable|string',
            'pt_number' => 'nullable|string',
            'branch_prefix' => [
                'required',
                'string',
                'size:4',
                Rule::unique('company_branch', 'branch_prefix')->ignore($request->branch_entity_id, 'branch_entity_id')
            ],
        ]);
        $validated['lwf_file_path'] = null;
        if ($request->hasFile('lwf_document')) {
            // Generate a custom filename using the account number
            $lwfNumber = $validated['lwf_number'] ?: 'default';
            $lwfFileName = 'lwf_' . $lwfNumber . '.' . $request->file('lwf_document')->getClientOriginalExtension();
            $lwfFilePath = $request->file('lwf_document')->storeAs('lwfInfo', $lwfFileName);
            $validated['lwf_file_path'] = $lwfFilePath;

            $lwfOriginalName = $request->file('lwf_document')->getClientOriginalName();
            $validated['lwf_doc_path'] = $lwfOriginalName;

        }

        $validated['pt_file_path'] = null;
        if ($request->hasFile('pt_document')) {
            // Generate a custom filename using the account number
            $ptNumber = $validated['pt_number'] ?: 'default';
            $ptFileName = 'pt_' . $ptNumber . '.' . $request->file('pt_document')->getClientOriginalExtension();
            $ptFilePath = $request->file('pt_document')->storeAs('ptInfo', $ptFileName);
            $validated['pt_file_path'] = $ptFilePath;

            $ptOriginalName = $request->file('pt_document')->getClientOriginalName();
            $validated['pt_doc_path'] = $ptOriginalName;

        }

        $validated['se_file_path'] = null;
        if ($request->hasFile('se_document')) {
            // Generate a custom filename using the account number
            $seNumber = $validated['registration_date'] ?: 'default';
            $seFileName = 'se_' . $seNumber . '.' . $request->file('se_document')->getClientOriginalExtension();
            $seFilePath = $request->file('se_document')->storeAs('seInfo', $seFileName);
            $validated['pt_file_path'] = $seFilePath;

            $seOriginalName = $request->file('se_document')->getClientOriginalName();
            $validated['se_doc_path'] = $seOriginalName;

        }
        
        try {
            if ($isUpdate) {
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
            $user_id = $request->user_id; 
            $module = 'Branch'; 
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

        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        // Fetch branch details with the necessary joins

            $data['branchData'] = BranchEntity::select(['company_branch.*', 'company.company_name', 'states.state_name', 'cityes.city_name','company_entity.entity_name','service_types.service_type_name'])
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->join('company', 'company.company_id', '=', 'company_entity.company_id')
            ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
            ->join('cityes', 'cityes.id', '=', 'company_branch.branch_city_id') // Use correct table name
            ->join('service_types', 'service_types.service_type_id', '=', 'company_branch.branch_category_id')
            ->where('branch_entity_id', $id)
            ->first();
            $data['pt_img_path'] = $this->getImagePath(  $data['branchData']['pt_doc_path'] ?? null);
            $data['lwf_img_path'] = $this->getImagePath(  $data['branchData']['lwf_doc_path'] ?? null);
            $data['se_img_path'] = $this->getImagePath(  $data['branchData']['se_doc_path'] ?? null);
        // Check if branch data exists
        if (!$data['branchData']) {
            return redirect()->back()->withErrors(['Branch not found.']);
        }
      
        // Fetch the list of entities for the selected company
       $data['entities'] = CompanyEntity::select('company_entity_id', 'entity_name')->get();


        // Fetch cities based on the selected state
        $data['cities'] = City::select('id', 'city_name')
            ->where('state_id', $data['branchData']->branch_state_id)
            ->get();

        // Return the view with the data
        return view('admin-main-view')->with($data);
    }

    public function getImagePath($imagePath)
    {
        if (!$imagePath) return null;

        $extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
        $imagePaths = [
            'png'  => '../assets/images/layouts/page-7/image2.svg',
            'jpg'  => '../assets/images/layouts/page-7/image2.svg',
            'jpeg' => '../assets/images/layouts/page-7/image2.svg',
            'svg'  => '../assets/images/layouts/page-7/image2.svg',
            'pdf'  => '../assets/images/layouts/page-7/pdf.png',
            'doc'  => '../assets/images/layouts/page-7/doc.png',
            'docx' => '../assets/images/layouts/page-7/doc.png',
        ];

        return $imagePaths[$extension] ?? null;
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
        $data['pt_img_path'] = $this->getImagePath(  $data['branchData']['pt_doc_path'] ?? null);
        $data['lwf_img_path'] = $this->getImagePath(  $data['branchData']['lwf_doc_path'] ?? null);
        $data['se_img_path'] = $this->getImagePath(  $data['branchData']['se_doc_path'] ?? null);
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



public function deleteBranch($branch_entity_id)
{
    try {
        // Find the branch by ID
        $branch = BranchEntity::findOrFail($branch_entity_id);
        
        // Check if the branch is already inactive
        if ($branch->is_active == 0) {
            return response()->json([
                'success' => false,
                'message' => 'The Entity Branch is already inactive.'
            ], 400);
        }

        // Mark the branch as inactive
        $branch->is_active = 0;
        $branch->save();
       
        // Set flash message
        session()->flash('success', 'The Branch has been marked as inactive successfully.');

        // Respond with success message
        return response()->json([
            'success' => true,
            'message' => 'The Branch has been marked as inactive successfully.'
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Branch not found.'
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
