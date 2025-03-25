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


class Entity_controller extends Controller
{
    protected $commanClass;

    protected $CompanyHierarchyController;
    protected $GeographicEntityController;
    protected $S3FileUploadController;


    // Single constructor that injects both controllers
    public function __construct(GeographicEntityController $GeographicEntityController, CompanyHierarchyController $CompanyHierarchyController ,S3FileUploadController $S3FileUploadController)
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

        $data['companies'] = CompanyModel::all()->where('status', 1)->where('is_active',1);
        if (isset($_GET['company_id']))
            $data['entity'] = CompanyEntity::select(['company_entity.*', 'company.prefix','company.company_name'])->withCount(['branches' => function ($query) { $query->where('is_active', 1);}])->join('company', 'company.company_id', '=', 'company_entity.company_id')->where('company_entity.company_id', $_GET['company_id'])->where('company_entity.is_active',1)->get();


        else
            $data['entity'] = CompanyEntity::select(['company_entity.*', 'company.prefix','company.company_name'])->withCount(['branches' => function ($query) { $query->where('is_active', 1);}])->join('company', 'company.company_id', '=', 'company_entity.company_id')->where('company_entity.is_active',1)->get();
        return view('admin-main-view')->with($data);
    }

    function create()
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $data['statesandcitiesandzones'] = $this->GeographicEntityController->geographicEntities();

        $data['userDetails'] = session('user_details');
        $data['page'] = "entity.add_entity";
        $data['companies'] = CompanyModel::all()->where('is_active', 1);
        $data['companies_types'] = CompanyType::all()->where ('is_active',1);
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
    
    $data['gst_img_path'] = $this->getImagePath(  $data['companyData']['gst_doc_path'] ?? null);
    $data['pan_img_path'] = $this->getImagePath(  $data['companyData']['pan_doc_path'] ?? null);
    $data['esic_img_path'] = $this->getImagePath(  $data['companyData']['esic_doc_path'] ?? null);
    $data['pf_img_path'] = $this->getImagePath(  $data['companyData']['pf_doc_path'] ?? null);
    $data['incor_img_path'] = $this->getImagePath(  $data['companyData']['incorporation_certificate_path'] ?? null);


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
        // Validate the input data
        $entityCount=CompanyEntity::all()->where('company_id',$request->company_id)->count();
        $prefix=CompanyModel::find($request->company_id,'prefix');

        $entitycomapringdata = CompanyEntity::where('company_entity_id', $request->entity_id)->first();
          // Validate ESIC document if ESIC number has changed and both are set
             // Validate the document files, including ESIC validation
             $state = State::where('state_name', $request->StateSelect)->first();
            //  $city = City::where('city_name', $request->CitySelect)->first();
             $city = City::where('city_name', $request->CitySelect)
                    ->orWhere('alternate_city_name', $request->CitySelect)
                    ->first();
             

             $validatedData = $request->merge([
                'company_id' => $request->input('company'),
                'entity_state_id' => $state ? $state->id : null, // Assign the state ID
                'entity_city_id' => $city ? $city->id : null,    // Assign the city ID
            ])->validate([
                'company_id' => 'required',
                'entity_name' => 'required',
                'entity_reg_office_address' => 'required',
                'entity_state_id' => 'required|exists:states,id',
                'entity_city_id' => 'required|exists:cityes,id',
                'gst_number' => 'required_if:gst_registered,Yes|nullable',
                
                'pf_code_number' => 'required_if:pf_registered,Yes|nullable',
               'pan' => 'required_if:pan_registered,Yes|nullable',
                'lin_number' => 'required_if:lin_registered,Yes|nullable|regex:/^[A-Z]{1}[0-9]{7}$/',
                'tan' => 'required_if:tan_registered,Yes|nullable|regex:/^[A-Z]{4}[0-9]{5}[A-Z]{1}$/',
                'incorporation_date' => 'required_if:incorp_registered,Yes|nullable|date',
                'commencement_date' => 'required|date',
                'entity_type_id' => 'required|integer',
                 'esic_number' => 'required_if:esic_registered,Yes|nullable',
                'nature_of_work' => 'required|string',
                'pan_file' => 'required_if:pan_registered,Yes|file',
                'pincode' => 'required|integer',
            ]);
            $directorNames = [];
            for ($i = 1; $i <= 5; $i++) {
                $directorNames[] = $request->input("director_names_$i");
            }

            $entity = new CompanyEntity(); // Use the correct model

            $entity->company_id = $request->company_id;
            $entity->entity_name = $request->entity_name;
            $entity->entity_reg_office_address = $request->entity_reg_office_address;
            $entity->entity_state_id = $validatedData['entity_state_id'];
            $entity->entity_city_id = $validatedData['entity_city_id'];

            $entity->gst_number = $request->gst_number;
            $entity->pf_code_number = $request->pf_code_number;
            $entity->pan = $request->pan;
            $entity->pincode = $request->pincode;
            $entity->lin_number = $request->lin_number;
            $entity->tan = $request->tan;
            $entity->incorporation_date = $request->incorporation_date;
            $entity->commencement_date = $request->commencement_date;
            $entity->entity_type_id = $request->entity_type_id;
            $entity->esic_number = $request->esic_number;
        
        
        $entity->nature_of_work = $request->nature_of_work;


       if ($request->entity_id == 0) {
        $entity->save();
        $entityfetechid = $entity->company_entity_id; // Get the inserted ID
    } else {
        CompanyEntity::where('company_entity_id', $request->entity_id)->update($entity->toArray());
        $entityfetechid = $request->entity_id; // Keep the existing ID for updates
    }
        
        // Initialize all document paths to null
        $documentPaths = ['pan_file_path', 'esic_file_path', 'gst_file_path', 'pf_file_path', 'incorporation_file_path'];
        $validated = array_fill_keys($documentPaths, null);

        if ($entityfetechid) {
            $entityID = $entityfetechid;
            // Document configuration
            $documents = [
                'pan' => ['document' => 'pan_file', 'numberKey' =>$validatedData['pan'], 'folder' => "entitypanInfo_{$entityID}",'storageDisk' => 's3', 'pathKey' => 'pan_file_path'],
                'esic' => ['document' => 'esic_document', 'numberKey' => $validatedData['esic_number'], 'folder' => "entityesicInfo_{$entityID}", 'storageDisk' => 's3', 'pathKey' => 'esic_file_path'],
                'gst' => ['document' => 'gst_document', 'numberKey' => $validatedData['gst_number'], 'folder' => "entitygstInfo_{$entityID}", 'storageDisk' => 's3', 'pathKey' => 'gst_file_path'],
                'pf' => ['document' => 'pf_file', 'numberKey' => $validatedData['pf_code_number'], 'folder' => "entitypfInfo_{$entityID}", 'storageDisk' => 's3', 'pathKey' => 'pf_file_path'],
                'incorporation' => ['document' => 'incorp_file', 'numberKey' => $entityID, 'folder' => "entityincorporationInfo_{$entityID}", 'storageDisk' => 's3', 'pathKey' => 'incorporation_file_path']
            ];

            $allFiles = [];

            foreach ($documents as $key => $doc) {
                $validated[$doc['pathKey']] = null; // Reset file path
            
                if ($request->hasFile($doc['document'])) {
                    $file = $request->file($doc['document']);
                    $number = $doc['numberKey'] ?? 'default';
                    $fileName = "{$key}_{$number}.{$file->getClientOriginalExtension()}";
            
                    $foldername = "company_{$request->company_id}/entity_{$entityID}/{$doc['folder']}";
                    $storageDisk = $doc['storageDisk']; // Fix: Ensure storageDisk is defined
            
                    // Store file data for batch upload
                    $allFiles[] = compact('foldername', 'fileName', 'storageDisk', 'file');
                }
            }
            

            // Upload files if available
            if ($allFiles) {
                $uploadRequest = new \Illuminate\Http\Request(['files' => $allFiles]);
                $uploadResponse = $this->S3FileUploadController->uploadFile($uploadRequest);
            }
        }

        $insertedId =  $request->entity_id==0?$entity->company_entity_id: $request->entity_id; // Assuming 'company_id' is the primary key in your CompanyModel
            $user_id = $request->user_id; // Get the user ID from the request
            $action = $request->entity_id==0?'ADDED':"Update"; // Define the action
            $module = 'CompanyEntity'; // Define the module
            $details = [
                'message' => 'Company Entity added',
                'entity_name' => $entity->entity_name,
                'entity_id' => $insertedId,
                'added_by' => $user_id,
                'timestamp' => now()->toString(),
            ];

            // Log the action in the Tracker model for company creation
            Tracker::create([
                'action' => $action,        // Set the action
                'model' => $module,         // Set the module name
                'record_id' => $insertedId, // Set the ID of the newly created company
                'user_id' => $user_id,      // Set the user ID who performed the action
                'details' => json_encode($details), // Convert details to JSON
                'created_at' => now(),      // Timestamp for when the action was logged
                'updated_at' => now(),      // Timestamp for when the action was logged
            ]);

        // Flash success message
        return redirect('/company-entity')->with('success', 'Company Entity successfully created');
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
   
            $folderPath = "company_{$companyData->company_id}/entity_{$companyData->company_entity_id}";

            // // // Get all files from S3 (including subdirectories)
            // // $data['latestFiles'] = array_values(array_column(array_reduce(
            // //     Storage::disk('s3')->allFiles($folderPath),
            // //     function ($carry, $file) {
            // //         $parts = explode('/', $file);
            // //         if (count($parts) > 1) {
            // //             $folder = $parts[count($parts) - 2];
            
            // //             // Filter only folders that start with "entity"
            //     if (!isset($latestFiles[$folder]) || $lastModified > $latestFiles[$folder]['timestamp']) {
            //             $latestFiles[$folder] = [
            //                 'timestamp' => $lastModified,
            //                 'url' => Storage::disk('s3')->url($file),
            //                 'extension' => $extension, // Store extension
            //             ];
            //         }
            // //             }
            // //         }
            // //         return $carry;
            // //     },
            // //     []
            // // ), 'url'));
            





            
        // Get all files from S3
        $files = Storage::disk('s3')->allFiles($folderPath); // Get all files (including subfolders)

        $latestFiles = [];
        
        foreach ($files as $file) {
            // Extract file extension
            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        
            // Extract folder name dynamically
            $parts = explode('/', $file);
            if (count($parts) > 1) {
                $folder = $parts[count($parts) - 2]; // Parent folder of the file
        
                // Ensure folder name starts with "entity" and ends with "_branch_entity_id"
                if (str_starts_with($folder, "entity") && str_ends_with($folder, "_{$companyData->company_entity_id}")) {
                    
                    $lastModified = Storage::disk('s3')->lastModified($file);
        
                    // Keep only the latest file per folder
                    if (!isset($latestFiles[$folder]) || $lastModified > $latestFiles[$folder]['timestamp']) {
                        $latestFiles[$folder] = [
                            'timestamp' => $lastModified,
                            'url' => Storage::disk('s3')->url($file),
                            'extension' => $extension, // Store extension
                        ];
                    }
                }
            }
        }
        
        // Assign a placeholder image based on file type
        foreach ($latestFiles as $folder => &$file) {
            $file['imageurlpath'] = $this->getPlaceholderImage($file['extension']);
        }
        
        // Store final processed data
        $data['latestFiles'] = $latestFiles;
        
        dd($data);
            
        return view('admin-main-view')->with($data);
    }




    
    private function getPlaceholderImage($extension)
{
    // Convert extension to lowercase
    $extension = strtolower($extension);

    // Mapping file extensions to their respective placeholder images
    $imagePaths = [
        'png'  => '../assets/images/layouts/page-7/image2.svg',
        'jpg'  => '../assets/images/layouts/page-7/image2.svg',
        'jpeg' => '../assets/images/layouts/page-7/image2.svg',
        'svg'  => '../assets/images/layouts/page-7/image2.svg',
        'pdf'  => '../assets/images/layouts/page-7/pdf.png',
        'doc'  => '../assets/images/layouts/page-7/doc.png',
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
    
            if (BranchEntity::where('company_entity_id', $company_entity_id)
            ->where('is_active', 1)
            ->exists()) {
            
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

}