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

use Illuminate\Support\Facades\DB;


class Entity_controller extends Controller
{
    protected $commanClass;

    protected $CompanyHierarchyController;
    protected $GeographicEntityController;

    // Single constructor that injects both controllers
    public function __construct(GeographicEntityController $GeographicEntityController, CompanyHierarchyController $CompanyHierarchyController)
    {
        // Initialize both controllers
        $this->GeographicEntityController = $GeographicEntityController;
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
            $data['entity'] = CompanyEntity::select(['company_entity.*', 'company.prefix'])->withCount(['branches' => function ($query) { $query->where('is_active', 1);}])->join('company', 'company.company_id', '=', 'company_entity.company_id')->where('company_entity.company_id', $_GET['company_id'])->where('company_entity.is_active',1)->get();


        else
            $data['entity'] = CompanyEntity::select(['company_entity.*', 'company.prefix'])->withCount(['branches' => function ($query) { $query->where('is_active', 1);}])->join('company', 'company.company_id', '=', 'company_entity.company_id')->where('company_entity.is_active',1)->get();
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
             $state = State::where('state_name', $request->StatutoryStateSelect)->first();
             $city = City::where('city_name', $request->StatutoryCitySelect)->first();
             


             $validatedData = $request->merge([
                'company_id' => $request->input('companySelect'),
                'entity_state_id' => $state ? $state->id : null, // Assign the state ID
                'entity_city_id' => $city ? $city->id : null,    // Assign the city ID
            ])->validate([
                'company_id' => 'required',
                'entity_name' => 'required',
                'entity_reg_office_address' => 'required',
                'entity_state_id' => 'required|exists:states,id',
                'entity_city_id' => 'required|exists:cityes,id',
                'gst_number' => 'required_if:gst_registered,Yes|nullable|regex:/^[0-9]{2}[A-Z]{4}[0-9]{4}[A-Z]{1}[1-9]{1}[A-Z]{1}[0-9]{1}$/',
                'pf_code_number' => 'required_if:pf_registered,Yes|nullable|regex:/^[A-Z]{2}[A-Z]{3}[0-9]{7}[A-Z0-9]{0,3}$/',
                'pan' => 'required_if:pan_registered,Yes|nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
                'lin_number' => 'required_if:lin_registered,Yes|nullable|regex:/^[A-Z]{1}[0-9]{7}$/',
                'tan' => 'required_if:tan_registered,Yes|nullable|regex:/^[A-Z]{4}[0-9]{5}[A-Z]{1}$/',
                'incorporation_date' => 'required_if:incorp_registered,Yes|nullable|date',
                'commencement_date' => 'required|date',
                'entity_type_id' => 'required|integer',
                'esic_number' => 'required_if:esic_registered,Yes|nullable|regex:/^[A-Z]{2}\d{15}$/',
                'nature_of_work' => 'required|string',
                'pan_file' => 'required_if:pan_registered,Yes|file',
                'pincode' => 'required|integer',
            ]);
        
            $directorNames = [];
            for ($i = 1; $i <= 5; $i++) {
                $directorNames[] = $request->input("director_names_$i");
            }

        $validatedData['pan_file_path'] = null;
        if ($request->hasFile('pan_file')) {
            // Generate a custom filename using the account number
            $panNumber = $validatedData['pan'] ?: 'default';
            $panFileName = 'pan_' . $panNumber . '.' . $request->file('pan_file')->getClientOriginalExtension();
            $panFilePath = $request->file('pan_file')->storeAs('panInfo', $panFileName);
            $validatedData['pan_file_path'] = $panFilePath;

            $panOriginalName = $request->file('pan_file')->getClientOriginalName();
             $validatedData['pan_doc_path'] = $panOriginalName;
        }

        $validatedData['gst_file_path'] = null;
        if ($request->hasFile('gst_document')) {
            // Generate a custom filename using the account number
            $gstNumber = $validatedData['gst_number'] ?: 'default';
            $gstFileName = 'gst_' . $gstNumber . '.' . $request->file('gst_document')->getClientOriginalExtension();
            $gstFilePath = $request->file('gst_document')->storeAs('gstInfo', $gstFileName);
            $validatedData['gst_file_path'] = $gstFilePath;


            $gstOriginalName = $request->file('gst_document')->getClientOriginalName();

        }

        $validatedData['esic_file_path'] = null;
        if ($request->hasFile('esic_document')) {
            // Generate a custom filename using the account number
            $esicNumber = $validatedData['esic_number'] ?: 'default';
            $esicFileName = 'esic_' . $esicNumber . '.' . $request->file('esic_document')->getClientOriginalExtension();
            $esicFilePath = $request->file('esic_document')->storeAs('esicInfo', $esicFileName);
            $validatedData['esic_file_path'] = $esicFilePath;

            $esicOriginalName = $request->file('esic_document')->getClientOriginalName();
            $validatedData['esic_doc_path'] = $esicOriginalName;

        }
        $validatedData['pf_file_path'] = null;
        if ($request->hasFile('pf_file')) {
            // Generate a custom filename using the account number
            $pfNumber = $validatedData['pf_code_number'] ?: 'default';
            $pfFileName = 'pf_' . $pfNumber . '.' . $request->file('pf_file')->getClientOriginalExtension();
            $pfFilePath = $request->file('pf_file')->storeAs('pfInfo', $pfFileName);
            $validatedData['pf_file_path'] = $pfFilePath;

            $pfOriginalName = $request->file('pf_file')->getClientOriginalName();
         $validatedData['pf_doc_path'] = $pfOriginalName;
        }

        $validatedData['incorporation_file_path'] = null;
        if ($request->hasFile('incorp_file')) {
            // Generate a custom filename using the account number
            $incorporationNumber = $validatedData['entity_name'] ?: 'default';
            $incorporationFileName = 'incorporation_' . $incorporationNumber . '.' . $request->file('incorp_file')->getClientOriginalExtension();
            $incorporationFilePath = $request->file('incorp_file')->storeAs('incorporationInfo', $incorporationFileName);
            $validatedData['incorporation_file_path'] = $incorporationFilePath;

            $incorporationOriginalName = $request->file('incorp_file')->getClientOriginalName();
             $validatedData['incorporation_certificate_path'] = $incorporationOriginalName;


         }


        // Create and save the entity
        $entity = new CompanyEntity(); // Use the correct model

        // Fill the entity fields with the validated request data

        $entity->company_id = $request->company_id;
        $entity->entity_name = $request->entity_name;
        $entity->entity_reg_office_address = $request->entity_reg_office_address;
        $entity->entity_state_id = $validatedData['entity_state_id'];;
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
      
        if (isset($esicOriginalName) && !empty($esicOriginalName)) {
            $entity->esic_doc_path = $esicOriginalName;
        }

        if (isset($panOriginalName) && !empty($panOriginalName)) {
            $entity->pan_doc_path = $panOriginalName;
        }

        if (isset($gstOriginalName) && !empty($gstOriginalName)) {

            $entity->gst_doc_path = $gstOriginalName;
        }

        if (isset($pfOriginalName) && !empty($pfOriginalName)) {
            $entity->pf_doc_path = $pfOriginalName;
        }

        if (isset($incorporationOriginalName) && !empty($incorporationOriginalName)) {
            $entity->incorporation_certificate_path = $incorporationOriginalName;
        }

       $entity->nature_of_work = $request->nature_of_work;




        if($request->entity_id==0)
            $entity->save();

        else{
            CompanyEntity::where('company_entity_id',operator: $request->entity_id)->update($entity->toArray());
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

            public function validateDocumentFiles($request, $entitycomapringdata)
        {
            // GST validation
            if ($request->form_name_value == '1' && $request->gst_registered === 'Yes') {
                if (isset($request->gst_number, $entitycomapringdata->gst_number) &&
                    $request->gst_number !== $entitycomapringdata->gst_number) {

                    if ($request->hasFile('gst_document')) {
                        $oldDocumentName = $entitycomapringdata->gst_doc_path ? basename($entitycomapringdata->gst_doc_path) : null;
                        $newDocumentName = $request->file('gst_document')->getClientOriginalName();

                        if ($oldDocumentName && $oldDocumentName !== $newDocumentName) {
                            return back()->withErrors(['gst_document' => 'GST number has changed. Please upload a new document.'])->withInput();
                        }
                    } else {
                        return back()->withErrors(['gst_number' => 'GST number cannot be changed without updating the document.'])->withInput();
                    }
                }
            } else {
                if ($request->form_name_value == '0' && $request->gst_registered === 'Yes') {
                    if (isset($request->gst_number) && !$request->hasFile('gst_document')) {
                        return back()->withErrors(['gst_document' => 'GST number has been added. Please upload the corresponding document.'])->withInput();
                    }
                }
            }

            // PF validation
            if ($request->form_name_value == '1' && $request->pf_registered === 'Yes') {
                if (isset($request->pf_code_number, $entitycomapringdata->pf_code_number) &&
                    $request->pf_code_number !== $entitycomapringdata->pf_code_number) {

                    if ($request->hasFile('pf_file')) {
                        $oldDocumentName = $entitycomapringdata->pf_file_path ? basename($entitycomapringdata->pf_file_path) : null;
                        $newDocumentName = $request->file('pf_file')->getClientOriginalName();

                        if ($oldDocumentName && $oldDocumentName !== $newDocumentName) {
                            return back()->withErrors(['pf_file' => 'PF number has changed. Please upload a new document.'])->withInput();
                        }
                    } else {
                        return back()->withErrors(['pf_code_number' => 'GST number cannot be changed without updating the document.'])->withInput();
                    }
                }
            } else {
                if ($request->form_name_value == '0' && $request->pf_registered === 'Yes') {
                    if (isset($request->pf_code_number) && !$request->hasFile('pf_file')) {
                        return back()->withErrors(['pf_file' => 'PF number has been added. Please upload the corresponding document.'])->withInput();
                    }
                }
            }

            // Incorporation certificate validation
            if ($request->form_name_value == '1' && $request->incorp_registered === 'Yes') {
                if (isset($request->incorporation_date, $entitycomapringdata->incorporation_date) &&
                    $request->incorporation_date !== $entitycomapringdata->incorporation_date) {

                    if ($request->hasFile('incorp_file')) {
                        $oldDocumentName = $entitycomapringdata->incorporation_certificate_path ? basename($entitycomapringdata->incorporation_certificate_path) : null;
                        $newDocumentName = $request->file('incorp_file')->getClientOriginalName();

                        if ($oldDocumentName && $oldDocumentName !== $newDocumentName) {
                            return back()->withErrors(['incorp_file' => 'Incorpation number has changed. Please upload a new document.'])->withInput();
                        }
                    } else {
                        return back()->withErrors(['incorporation_date' => 'Incorpation number cannot be changed without updating the document.'])->withInput();
                    }
                }
            } else {
                if ($request->form_name_value == '0' && $request->incorp_registered === 'Yes') {
                    if (isset($request->incorporation_date) && !$request->hasFile('incorp_file')) {
                        return back()->withErrors(['incorp_file' => 'Incorpation number has been added. Please upload the corresponding document.'])->withInput();
                    }
                }
            }

            // PAN validation
            if ($request->form_name_value == '1' && $request->pan_registered === 'Yes') {
                if (isset($request->pan, $entitycomapringdata->pan) &&
                    $request->pan !== $entitycomapringdata->pan) {

                    if ($request->hasFile('pan_file')) {
                        $oldDocumentName = $entitycomapringdata->pan_doc_path ? basename($entitycomapringdata->pan_doc_path) : null;
                        $newDocumentName = $request->file('pan_file')->getClientOriginalName();

                        if ($oldDocumentName && $oldDocumentName !== $newDocumentName) {
                            return back()->withErrors(['gst_document' => 'GST number has changed. Please upload a new document.'])->withInput();
                        }
                    } else {
                        return back()->withErrors(['pan' => 'Pan number cannot be changed without updating the document.'])->withInput();
                    }
                }
            } else {
                if ($request->form_name_value == '0' && $request->pan_registered === 'Yes') {
                    if (isset($request->pan) && !$request->hasFile('pan_file')) {
                        return back()->withErrors(['pan_file' => 'Pan number has been added. Please upload the corresponding document.'])->withInput();
                    }
                }
            }

            // ESIC validation
            if ($request->form_name_value == '1' && $request->esic_registered === 'Yes') {
                if (isset($request->esic_number, $entitycomapringdata->esic_number) &&
                    $request->esic_number !== $entitycomapringdata->esic_number) {

                    if ($request->hasFile('esic_document')) {
                        $oldDocumentName = $entitycomapringdata->esic_doc_path ? basename($entitycomapringdata->esic_doc_path) : null;
                        $newDocumentName = $request->file('esic_document')->getClientOriginalName();

                        if ($oldDocumentName && $oldDocumentName !== $newDocumentName) {
                            return back()->withErrors(['esic_document' => 'ESIC number has changed. Please upload a new document.'])->withInput();
                        }
                    } else {
                        return back()->withErrors(['esic_number' => 'ESIC number cannot be changed without updating the document.'])->withInput();
                    }
                }
            } else {
                if ($request->form_name_value == '0' && $request->esic_registered === 'Yes') {
                    if (isset($request->esic_number) && !$request->hasFile('esic_document')) {
                        return back()->withErrors(['esic_document' => 'ESIC number has been added. Please upload the corresponding document.'])->withInput();
                    }
                }
            }

            return null; // No validation errors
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
        $data['companyData'] = CompanyEntity::select(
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
            $data['gst_img_path'] = $this->getImagePath(  $data['companyData']['gst_doc_path'] ?? null);
            $data['pan_img_path'] = $this->getImagePath(  $data['companyData']['pan_doc_path'] ?? null);
            $data['esic_img_path'] = $this->getImagePath(  $data['companyData']['esic_doc_path'] ?? null);
            $data['pf_img_path'] = $this->getImagePath(  $data['companyData']['pf_doc_path'] ?? null);
            $data['incor_img_path'] = $this->getImagePath(  $data['companyData']['incorporation_certificate_path'] ?? null);


        // Check if the entity was found
        if (!$data['companyData']) {
            return redirect()->back()->withErrors(['Entity not found.']);
        }

        // Retrieve other data for dropdowns (states, cities, companies, company types)
        $data['states'] = State::select('id as state_id', 'state_name')->get();
        $data['cities'] = City::select('id as city_id', 'city_name')->get();  // Ensure this is the correct model
        $data['companies'] = CompanyModel::where('status', 1)->get();
        $data['companies_types'] = CompanyType::where('is_active', 1)->get(); // Make sure this is correct

        // Render the view with the retrieved data
        return view('admin-main-view')->with($data);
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