<?php

namespace App\Http\Controllers;
use App\Models\CompanyType;
use App\Services\DocumentValidator;
use App\Models\Directors;

use Illuminate\Validation\Rule;

use App\Models\BranchEntity;
use App\Models\City;
use App\Models\CompanyEntity; // Import the model
use App\Models\CompanyModel;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\Tracker;
use App\Models\IdentityInformation;

use Illuminate\Support\Facades\Storage;

use Illuminate\Contracts\Support\ValidatedData;
use App\Http\Controllers\S3FileUploadController;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 


class Entity_controller extends Controller
{
    protected $commanClass;

    protected $CompanyHierarchyController;
    protected $GeographicEntityController;
    protected $S3FileUploadController;


    // Single constructor that injects both controllers
    public function __construct(GeographicEntityController $GeographicEntityController, CompanyHierarchyController $CompanyHierarchyController, S3FileUploadController $S3FileUploadController)
    {
        // Initialize both controllers
        $this->GeographicEntityController = $GeographicEntityController;
        $this->S3FileUploadController = $S3FileUploadController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }


    function index()
    {



        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['statesandcitiesandzones'] = $this->GeographicEntityController->geographicEntities();

        $data['userDetails'] = session('user_details');
        $data['page'] = "entity.entity_list";
        $data['directors'] = Directors::where('is_active', 1)->get(['director_id', 'company_entity_id']);

        $data['companies'] = CompanyModel::all()->where('status', 1)->where('is_active', 1);
        if (isset($_GET['company_id']))
            $data['entity'] = CompanyEntity::select(['company_entity.*', 'company.prefix', 'company.company_name'])->withCount(['branches' => function ($query) {
                $query->where('is_active', 1); }])->join('company', 'company.company_id', '=', 'company_entity.company_id')->where('company_entity.company_id', $_GET['company_id'])->where('company_entity.is_active', 1)->get();
        else
            $data['entity'] = CompanyEntity::select(['company_entity.*', 'company.prefix', 'company.company_name'])->withCount(['branches' => function ($query) {
                $query->where('is_active', 1); }])->join('company', 'company.company_id', '=', 'company_entity.company_id')->where('company_entity.is_active', 1)->get();
        return view('admin-main-view')->with($data);
    }

    function create()
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $data['statesandcitiesandzones'] = $this->GeographicEntityController->geographicEntities();

        $data['userDetails'] = session('user_details');
        $data['page'] = "entity.add_entity";
        $data['companies'] = CompanyModel::all()->where('is_active', 1);
        $data['companies_types'] = CompanyType::all()->where('is_active', 1);
        $data['states'] = State::select('id as state_id', 'state_name')->orderBy('state_name', 'asc')->get();



        return view('admin-main-view')->with($data);

    }



    public function show(string $id)
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "entity.add_entity";
        $data['edit'] = 1;

        // Fetch all states for dropdown
        $data['states'] = State::select('id as state_id', 'state_name')->orderBy('state_name', 'asc')->get();

        // Fetch specific company entity based on $id
        $data['companyData'] = CompanyEntity::where('company_entity_id', $id)->first(); // Fetch a single entity

        $data['gst_img_path'] = $this->getImagePath($data['companyData']['gst_doc_path'] ?? null);
        $data['pan_img_path'] = $this->getImagePath($data['companyData']['pan_doc_path'] ?? null);
        $data['esic_img_path'] = $this->getImagePath($data['companyData']['esic_doc_path'] ?? null);
        $data['pf_img_path'] = $this->getImagePath($data['companyData']['pf_doc_path'] ?? null);
        $data['incor_img_path'] = $this->getImagePath($data['companyData']['incorporation_certificate_path'] ?? null);


        // Check if the entity was found
        if (!$data['companyData']) {
            return redirect()->back()->withErrors(['Company entity not found.']);
        }

        // Fetch cities based on the entity's state_id
        $data['cities'] = City::select('id as city_id', 'city_name')
            ->where('state_id', $data['companyData']->entity_state_id) // Assuming 'branch_state_id' exists in CompanyEntity
            ->get();

        // Fetch active companies and company types
        $data['companies'] = CompanyModel::where('status', 1)->get();
        $data['companies_types'] = CompanyType::where('is_active', 1)->get();

        // Debugging output to check if branch_city_id and cities are correct
        // dd($data['companyData']->branch_city_id, $data['cities']);

        // Render the view with data
        return view('admin-main-view')->with($data);
    }
   
    public function store(Request $request)
    {
        $data['userDetails'] = session('user_details');
    
        // Check if entity already exists
        $entity = CompanyEntity::where('company_entity_id', $request->entity_id)->first();
    
        // Fetch state and city IDs
        $state = State::where('state_name', $request->StateSelect)->first();
        $city = City::where('city_name', $request->CitySelect)
            ->orWhere('alternate_city_name', $request->CitySelect)
            ->first();

                    // Validation
            $request->merge([
                'company_id'       => $request->input('company'),
                'entity_state_id'  => $state ? $state->id : null,
                'entity_city_id'   => $city ? $city->id : null,
            ]);

            $validatedData = $request->validate([
                'company_id'                => 'required',
                'entity_name'               => 'required',
                'entity_reg_office_address' => 'required',
                'gst_number'                => 'required_if:gst_registered,Yes|nullable',
                'pf_code_number'            => 'required_if:pf_registered,Yes|nullable',
                'pan'                       => 'required_if:pan_registered,Yes|nullable',
                'lin_number'                => 'required_if:lin_registered,Yes|nullable|regex:/^[A-Z]{1}[0-9]{7}$/',
                'tan'                       => 'required_if:tan_registered,Yes|nullable|regex:/^[A-Z]{4}[0-9]{5}[A-Z]{1}$/',
                'incorporation_date'        => 'required_if:incorp_registered,Yes|date',
                'commencement_date'         => 'required|date',
                'entity_type_id'            => 'required|integer',
                'esic_number'               => 'required_if:esic_registered,Yes|nullable',
                'nature_of_work'            => 'required|string',
                'pincode'                   => 'required|integer',
                'entity_state_id'           => 'nullable|integer',  // <-- added state id
                'entity_city_id'            => 'nullable|integer',  // <-- added city id
            ]);

    
        // If entity does not exist, create a new one
        if (!$entity) {
            $entity = new CompanyEntity();
        }
    
        // Assign validated values to entity model
        foreach ($validatedData as $key => $value) {
            if (!is_null($value)) {
                $entity->$key = $value;
            }
        }
        $entity->save();
        $entityId = $entity->company_entity_id;
    
        // Define document types for file uploads
        $documents = [
            'pan_file'         => ['document' => 'pan_file', 'folder' => "entitypanInfo_{$entityId}", 'pathKey' => 'pan_file_path'],
            'esic_document'    => ['document' => 'esic_document', 'folder' => "entityesicInfo_{$entityId}", 'pathKey' => 'esic_file_path'],
            'gst_document'     => ['document' => 'gst_document', 'folder' => "entitygstInfo_{$entityId}", 'pathKey' => 'gst_file_path'],
            'pf_file'          => ['document' => 'pf_file', 'folder' => "entitypfInfo_{$entityId}", 'pathKey' => 'pf_file_path'],
            'incorp_file'      => ['document' => 'incorp_file', 'folder' => "entityincorporationInfo_{$entityId}", 'pathKey' => 'incorporation_file_path'],
        ];
    
        $allFiles = [];
        foreach ($documents as $key => $doc) {
            $validated[$doc['pathKey']] = null; // Reset file path
    
            if ($request->hasFile($doc['document'])) {
                $file = $request->file($doc['document']);
                $fileName = "{$key}.{$file->getClientOriginalExtension()}";
    
                $foldername = "company_{$request->company_id}/entity_{$entityId}/{$doc['folder']}/";
                $storageDisk = "s3"; // Storage disk
                $document_type = $key; // Document type
    
                // Prepare for batch file upload
                $allFiles[] = compact('foldername', 'fileName', 'storageDisk', 'file', 'document_type');
            }
        }
    
        // Upload files if any
        if ($allFiles) {
            $uploadRequest = new \Illuminate\Http\Request(['files' => $allFiles]);
            $this->S3FileUploadController->uploadFile($uploadRequest, 'entity_table', $entityId);
        }
    
        // Log action in Tracker
        Tracker::create([
            'action'    => $request->entity_id == 0 ? 'ADDED' : "UPDATED",
            'model'     => 'CompanyEntity',
            'record_id' => $entityId,
            'user_id'   => $request->user_id,
            'details'   => json_encode([
                'message' => $request->entity_id == 0 ? 'Company Entity added' : 'Company Entity updated',
                'entity_name' => $entity->entity_name,
                'entity_id' => $entityId,
                'modified_by' => $request->user_id,
                'timestamp' => now()->toString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
            if($request->viewform == 1){
                    return response()->json([
                        'status' => 'success',
                        'message' => $request->entity_id == 0 ? 'Company Entity successfully created' : 'Company Entity successfully updated',
                    ]);
                
                }
        return redirect('/company-entity')->with('success', $request->entity_id == 0 ? 'Company Entity successfully created' : 'Company Entity successfully updated');
    }
   

    public function getImagePath($imagePath)
    {
        if (!$imagePath)
            return null;

        $extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
        $imagePaths = [
            'png' => '../assets/images/layouts/page-7/image2.svg',
            'jpg' => '../assets/images/layouts/page-7/image2.svg',
            'jpeg' => '../assets/images/layouts/page-7/image2.svg',
            'svg' => '../assets/images/layouts/page-7/image2.svg',
            'pdf' => '../assets/images/layouts/page-7/pdf.png',
            'doc' => '../assets/images/layouts/page-7/doc.png',
            'docx' => '../assets/images/layouts/page-7/doc.png',
        ];

        return $imagePaths[$extension] ?? null;
    }
    public function getCompanyEntities($company_id)
    {
        $entities = CompanyEntity::where('company_id', $company_id)->where('is_active', 1)->get();

        if ($entities->isEmpty()) {
            return response()->json(['message' => 'No active entities found for this company.'], 404);
        }

        return response()->json($entities);

    }
    public function getAllCompany()
    {
        $companies = CompanyModel::all();
        return response()->json($companies);
    }
    public function view()
    {
        $data['page'] = "company.view_entity";
        $data['companies'] = CompanyModel::all()->where('status', 1);
        $data['entity'] = CompanyEntity::all();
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
    public function showUploadForm()
    {
        $data['page'] = "entity.upload_entity";
        $data['companies'] = CompanyModel::all()->where('status', 1);
        return view('admin-main-view')->with($data);
    }

    public function showCompanyEntity($id)
    {

        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $data['companies_types'] = CompanyType::all()->where('is_active', 1);


        $data['userDetails'] = session('user_details');
        // Set the view page
        $data['page'] = "entity.view_entities";

        // Retrieve the company entity data with correct table and column names
        $companyData = CompanyEntity::select(
            'company_entity.*',
            'states.state_name',
            'cityes.city_name',  // Make sure 'cityes' is the correct table name
            'company_types.company_type_name',  // Adjust according to your table structure
            'company.company_name'
        )
            ->leftJoin('states', 'company_entity.entity_state_id', '=', 'states.id')
            ->leftJoin('cityes', 'company_entity.entity_city_id', '=', 'cityes.id') // Make sure this is correct
            ->leftJoin('company_types', 'company_entity.entity_type_id', '=', 'company_types.company_type_id') // Ensure you are using the correct column
            ->leftJoin('company', 'company_entity.company_id', '=', 'company.company_id')
            ->where('company_entity.company_entity_id', $id)  // Ensure the primary key is correct
            ->first();
        $data['companyData'] = $companyData;
        $data['latestFiles'] = $this->S3FileUploadController->EntitysubmitDoc($id, 'entity_table');
        // $data['latestFiles'] = $this->S3FileUploadController->getLatestFilesFromS3($companyData->company_entity_id, 'entity');
        return view('admin-main-view')->with($data);
    }


    private function getPlaceholderImage($extension)
    {
        // Convert extension to lowercase
        $extension = strtolower($extension);

        // Mapping file extensions to their respective placeholder images
        $imagePaths = [
            'png' => '../assets/images/layouts/page-7/image2.svg',
            'jpg' => '../assets/images/layouts/page-7/image2.svg',
            'jpeg' => '../assets/images/layouts/page-7/image2.svg',
            'svg' => '../assets/images/layouts/page-7/image2.svg',
            'pdf' => '../assets/images/layouts/page-7/pdf.png',
            'doc' => '../assets/images/layouts/page-7/doc.png',
            'docx' => '../assets/images/layouts/page-7/doc.png',
        ];

        // Use the same placeholder for multiple Excel formats
        if (in_array($extension, ['xls', 'xlsx', 'xlsm'])) {
            return '../assets/images/layouts/page-7/excel.png';
        }

        // Return the matching placeholder or a default "no files" image
        return $imagePaths[$extension] ?? '../assets/images/layouts/page-7/nofiles.png';
    }



    public function deleteCompanyEntity($company_entity_id)
    {
        try {
            // Query to check if the company exists
            $companyEntity = CompanyEntity::findOrFail($company_entity_id); // Assuming you have a Company model

            // Check if the company is already inactive
            if ($companyEntity->is_active == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'The company is already inactive.'
                ], 400);
            }

            // Mark the company as inactive
            $companyEntity->is_active = 0;
            $companyEntity->save();

            if (
                BranchEntity::where('company_entity_id', $company_entity_id)
                    ->where('is_active', 1)
                    ->exists()
            ) {

                BranchEntity::where('company_entity_id', $company_entity_id)->update(['is_active' => 0]);
            }


            session()->flash('success', 'The entity  has been deactivated successfully.');


            // Respond with success message
            return response()->json([
                'success' => true,
                'message' => 'The  entity has been marked as inactive successfully.'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'entity not found.'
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


    public function viewentitystore(Request $request)
    {
        $data['userDetails'] = session('user_details');

        // Check if entity already exists
        $entity = CompanyEntity::where('company_entity_id', $request->entity_id)->first();

        // Fetch state and city IDs
        $state = State::where('state_name', $request->StateSelect)->first();
        $city = City::where('city_name', $request->CitySelect)
            ->orWhere('alternate_city_name', $request->CitySelect)
            ->first();

        // Validation
        $validatedData = $request->merge([
            'company_id'       => $request->input('company'),
            'entity_state_id'  => $state ? $state->id : null,
            'entity_city_id'   => $city ? $city->id : null,
        ])->validate([
            'company_id'              => 'required',
            'entity_name'             => 'required',
            'entity_reg_office_address' => 'required',
            'entity_state_id'         => 'required|exists:states,id',
            'entity_city_id'          => 'required|exists:cityes,id',
            'gst_number'              => 'required_if:gst_registered,Yes|nullable',
            'pf_code_number'          => 'required_if:pf_registered,Yes|nullable',
            'pan'                     => 'required_if:pan_registered,Yes|nullable',
            'lin_number'              => 'required_if:lin_registered,Yes|nullable|regex:/^[A-Z]{1}[0-9]{7}$/',
            'tan'                     => 'required_if:tan_registered,Yes|nullable|regex:/^[A-Z]{4}[0-9]{5}[A-Z]{1}$/',
            'incorporation_date'      => 'required_if:incorp_registered,Yes|date',
            'commencement_date'       => 'required|date',
            'entity_type_id'          => 'required|integer',
            'esic_number'             => 'required_if:esic_registered,Yes|nullable',
            'nature_of_work'          => 'required|string',
            'pincode'                 => 'required|integer',
        ]);

        // Create or update entity
        if (!$entity) {
            $entity = new CompanyEntity();
        }

        foreach ($validatedData as $key => $value) {
            if (!is_null($value)) {
                $entity->$key = $value;
            }
        }
        $entity->save();
        $entityId = $entity->company_entity_id;

        // Document uploads
        $documents = [
            'pan_file'         => ['document' => 'pan_file', 'folder' => "entitypanInfo_{$entityId}", 'pathKey' => 'pan_file_path'],
            'esic_document'    => ['document' => 'esic_document', 'folder' => "entityesicInfo_{$entityId}", 'pathKey' => 'esic_file_path'],
            'gst_document'     => ['document' => 'gst_document', 'folder' => "entitygstInfo_{$entityId}", 'pathKey' => 'gst_file_path'],
            'pf_file'          => ['document' => 'pf_file', 'folder' => "entitypfInfo_{$entityId}", 'pathKey' => 'pf_file_path'],
            'incorp_file'      => ['document' => 'incorp_file', 'folder' => "entityincorporationInfo_{$entityId}", 'pathKey' => 'incorporation_file_path'],
        ];

        $allFiles = [];
        foreach ($documents as $key => $doc) {
            $validated[$doc['pathKey']] = null;

            if ($request->hasFile($doc['document'])) {
                $file = $request->file($doc['document']);
                $fileName = "{$key}.{$file->getClientOriginalExtension()}";
                $foldername = "company_{$request->company_id}/entity_{$entityId}/{$doc['folder']}/";
                $storageDisk = "s3";
                $document_type = $key;

                $allFiles[] = compact('foldername', 'fileName', 'storageDisk', 'file', 'document_type');
            }
        }

        if ($allFiles) {
            $uploadRequest = new \Illuminate\Http\Request(['files' => $allFiles]);
            $this->S3FileUploadController->uploadFile($uploadRequest, 'entity_table', $entityId);
        }

        // Log to Tracker
        Tracker::create([
            'action'    => $request->entity_id == 0 ? 'ADDED' : "UPDATED",
            'model'     => 'CompanyEntity',
            'record_id' => $entityId,
            'user_id'   => $request->user_id,
            'details'   => json_encode([
                'message' => $request->entity_id == 0 ? 'Company Entity added' : 'Company Entity updated',
                'entity_name' => $entity->entity_name,
                'entity_id' => $entityId,
                'modified_by' => $request->user_id,
                'timestamp' => now()->toString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => $request->entity_id == 0 ? 'Company Entity successfully created' : 'Company Entity successfully updated',
        ]);
    }
    }