<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

use App\Models\BranchEntity;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;

use App\Models\State;
use App\Models\City;
use App\Models\Zone;
use App\Models\Tracker;
use App\Models\ServiceType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


use App\Http\Controllers\CompanyHierarchyController;

use App\Http\Controllers\S3FileUploadController;


class BranchController extends Controller
{

    protected $CompanyHierarchyController;
    protected $S3FileUploadController;


    public function __construct(CompanyHierarchyController $CompanyHierarchyController ,S3FileUploadController  $S3FileUploadController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;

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
        $isUpdate = $request->has('branch_entity_id') && $request->branch_entity_id;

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
            'working_from_time' => 'required',
            'working_to_time'   => 'required',
            'interval_from_time' => 'required',
            'interval_to_time'   => 'required',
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
                'required', 'string', 'size:4',
                Rule::unique('company_branch', 'branch_prefix')->ignore($request->branch_entity_id, 'branch_entity_id')
            ],
        ]);

        // Default file paths
        $validated['lwf_file_path'] = $validated['pt_file_path'] = $validated['se_file_path'] = null;

        try {
            if ($isUpdate) {
                $branch = BranchEntity::findOrFail($request->branch_entity_id);
                $branch->update($validated);
                $action = 'UPDATED';
                $message = 'Branch Entity has been updated successfully.';
            } else {
                $branch = BranchEntity::create($validated);
                $action = 'ADDED';
                $message = 'Branch Entity has been added successfully.';
            }

            if ($branch) {
                $branchId = $branch->branch_entity_id; // Get the ID of the record

                $documents = [
                    'lwf' => [
                        'document' => 'lwf_document',
                        'number' => $validated['lwf_number'] ?? 'default',
                        'folder' => "branchlwfInfo_{$branchId}",
                        'storageDisk' => 's3',
                        'pathKey' => 'lwf_file_path'
                    ],
                    'pt' => [
                        'document' => 'pt_document',
                        'number' => $validated['pt_number'] ?? 'default',
                        'folder' => "branchptfInfo_{$branchId}",
                        'storageDisk' => 's3',
                        'pathKey' => 'pt_file_path'
                    ],
                    'se' => [
                        'document' => 'se_document',
                        'number' => $validated['registration_date'] ?? 'default',
                        'folder' => "branchseInfo_{$branchId}",
                        'storageDisk' => 's3',
                        'pathKey' => 'se_file_path'
                    ]
                ];

                $allFiles = [];

                foreach ($documents as $key => $doc) {
                    if ($request->hasFile($doc['document'])) {
                        $document_type = $doc['document'];
                        $file = $request->file($doc['document']);
                        $fileName = "{$key}_{$doc['number']}.{$file->getClientOriginalExtension()}";

                        $folderPath = "company_{$validated['company_id']}/entity_{$validated['company_entity_id']}/branch_{$branchId}/{$doc['folder']}/";

                        // Store each file data for later processing
                        $allFiles[] = [
                            'foldername' => $folderPath,
                            'fileName' => $fileName,
                            'storageDisk' => $doc['storageDisk'],
                            'file' => $file,
                            'document_type' => $document_type
                        ];
                    }
                }

                // If there are files to upload, create a single request
                if (!empty($allFiles)) {
                    $uploadRequest = new \Illuminate\Http\Request();
                    $uploadRequest->merge(['files' => $allFiles]);

                    // Call file upload function once
                    $uploadResponse = $this->S3FileUploadController->uploadFile($uploadRequest,"branch_table",$branchId);
                }
            }

            // Log action in Tracker
            Tracker::create([
                'action' => $action,
                'model' => 'Branch',
                'record_id' => $branch->branch_entity_id,
                'user_id' => $request->user_id,
                'details' => json_encode([
                    'message' => $action === 'ADDED' ? 'Branch added' : 'Branch updated',
                    'branch_name' => $branch->branch_name,
                    'branch_id' => $branch->branch_entity_id,
                    'user_id' => $request->user_id,
                    'timestamp' => now()->toString(),
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect('/branch')->with('success', $message);
        } catch (QueryException $e) {
            Log::error('Database Query Error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Database error occurred.']);
        } catch (\Exception $e) {
            Log::error('General Error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Unexpected error occurred.']);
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

        // Fetch branch data
        $branchData = BranchEntity::select([
                'company_branch.*',
                'company.company_name',
                'states.state_name',
                'cityes.city_name',
                'company_entity.entity_name',
                'service_types.service_type_name'
            ])
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->join('company', 'company.company_id', '=', 'company_entity.company_id')
            ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
            ->join('cityes', 'cityes.id', '=', 'company_branch.branch_city_id')
            ->join('service_types', 'service_types.service_type_id', '=', 'company_branch.branch_category_id')
            ->where('company_branch.branch_entity_id', $id)
            ->first();

        // Check if branch data exists
        if (!$branchData) {
            return redirect()->back()->withErrors(['Branch not found.']);
        }

        // Assign branch data
        $data['branchData'] = $branchData;
        $data['latestFiles'] = $this->S3FileUploadController->EntitysubmitDoc($id,'branch_table');
        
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

    public function updateBranchFiles(Request $request)
{
    try {
        Log::info('Received Update Request:', $request->all());

        $validated = $request->validate([
            'branch_entity_id' => 'required|integer',
            'company_id' => 'required|integer',
            'company_entity_id' => 'required|integer',
            'lwf_number' => 'nullable|string',
            'pt_number' => 'nullable|string',
            'reg_no' => 'nullable|string',
            'registration_date' => 'nullable|date',
        ]);

        $branch = BranchEntity::findOrFail($validated['branch_entity_id']);

        // Update only fields that are present in the request
        foreach (['lwf_number', 'reg_no', 'registration_date', 'pt_number'] as $field) {
            if ($request->has($field)) {
                $branch->$field = $request->$field !== '' ? $request->$field : null;
            }
        }

        $branch->save();

        //Handle file uploads
        $documents = [
            'lwf' => [
                'document' => 'lwf_document',
                'folder' => "branchlwfInfo_{$branch->branch_entity_id}",
                'storageDisk' => 's3',
                'pathKey' => 'lwf_file_path'
            ],
            'pt' => [
                'document' => 'pt_document',
                'folder' => "branchptfInfo_{$branch->branch_entity_id}",
                'storageDisk' => 's3',
                'pathKey' => 'pt_file_path'
            ],
            'se' => [
                'document' => 'se_document',
                'folder' => "branchseInfo_{$branch->branch_entity_id}",
                'storageDisk' => 's3',
                'pathKey' => 'se_file_path'
            ]
        ];

        $allFiles = [];
        foreach ($documents as $key => $doc) {
            if ($request->hasFile($doc['document'])) {
                $file = $request->file($doc['document']);
                $fileName = "{$key}_{$branch->branch_entity_id}." . $file->getClientOriginalExtension();
                $folderPath = "company_{$validated['company_id']}/entity_{$validated['company_entity_id']}/branch_{$branch->branch_entity_id}/{$doc['folder']}/";

                // Store file details for S3 upload
                $allFiles[] = [
                    'foldername' => $folderPath,
                    'fileName' => $fileName,
                    'storageDisk' => $doc['storageDisk'],
                    'file' => $file,
                    'document_type' => $doc['document']
                ];
            }
        }

        // Upload all files in a single request
        if (!empty($allFiles)) {
            $uploadRequest = new \Illuminate\Http\Request();
            $uploadRequest->merge(['files' => $allFiles]);
            $this->S3FileUploadController->uploadFile($uploadRequest, "branch_table", $branch->branch_entity_id);
        }

        return response()->json(['success' => true, 'message' => 'File updated successfully']);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['success' => false, 'error' => $e->errors()], 422);
    } catch (\Exception $e) {
        Log::error('Error updating file: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

    
}
