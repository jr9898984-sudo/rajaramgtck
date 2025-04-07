<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;
use App\Models\BranchEntity;
use App\Models\CompanyContentRegister;
use Illuminate\Support\Facades\DB;

use App\Models\ContentRegister; // Assuming your model name is ContentRegister


class CompanyContentRegisterController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   

    public function index()
    {
        $data['page'] = "CompanyContentRegister.company_content_register_list";
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $data['companyContentRegisters'] = DB::table('company_content_register')
            ->leftJoin('content_register', 'company_content_register.page_id', '=', 'content_register.id')
            ->leftJoin('company', 'company_content_register.company_id', '=', 'company.company_id')
            ->leftJoin('company_entity', 'company_content_register.entity_id', '=', 'company_entity.company_entity_id')
            ->leftJoin('company_branch', 'company_content_register.branch_id', '=', 'company_branch.branch_entity_id')
            ->select(
                'company_content_register.id',
                'company_content_register.header_details',
                  'company_content_register.page_id',
                'content_register.page_name', 'company_content_register.company_id',
                'company_content_register.entity_id',
                'company_content_register.branch_id',
                'company.company_name',
                'company_entity.entity_name',
                'company_branch.branch_name'
            )
          
            ->where('company_content_register.status', '!=', 0)
            ->get();
    
        return view('admin-main-view')->with($data);
    }
//     public function index(Request $request)
// {
//     $data['page'] = "CompanyContentRegister.company_content_register_list";
//     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

//     $query = DB::table('company_content_register')
//         ->leftJoin('content_register', 'company_content_register.page_id', '=', 'content_register.id')
//         ->leftJoin('company', 'company_content_register.company_id', '=', 'company.company_id')
//         ->leftJoin('company_entity', 'company_content_register.entity_id', '=', 'company_entity.company_entity_id')
//         ->leftJoin('company_branch', 'company_content_register.branch_id', '=', 'company_branch.branch_entity_id')
//         ->select(
//             'company_content_register.id',
//             'company_content_register.header_details',
//             'company_content_register.page_id',
//             'content_register.page_name', 'company_content_register.company_id',
//             'company_content_register.entity_id',
//             'company_content_register.branch_id',
//             'company.company_name',
//             'company_entity.entity_name',
//             'company_branch.branch_name'
//         )
//         ->where('company_content_register.status', '!=', 0);

//     if ($request->filled('branch')) {
//         $query->where('company_content_register.branch_id', $request->get('branch'));
//     }

//     $data['companyContentRegisters'] = $query->get();

//     return view('admin-main-view')->with($data);
// }

 
    

    public function create(Request $request)
    {
        $id = $request->query('id'); // Retrieve 'id' from the query string
        // $pages = ContentRegister::select('id', 'page_name')->get();
        $pages = ContentRegister::select('id', 'page_name', 'header_details')->get();

        $companies = CompanyModel::select('company_id', 'company_name')->get();
    
        // Fetch data for editing if ID exists
        $companycontent = $id ? CompanyContentRegister::find($id) : null;
    
        return view('admin-main-view', [
            'page' => 'CompanyContentRegister.add_company_content_register',
            'pages' => $pages,
            'companies' => $companies,
            'companycontent' => $companycontent
        ]);
    }
    
    
public function getEntitiesAndBranches($company_id)
{
    $entities = CompanyEntity::where('company_id', $company_id)->select('company_entity_id', 'entity_name')->get();
    $branches = BranchEntity::where('company_id', $company_id)->select('branch_entity_id', 'branch_name')->get();

    return response()->json([
        'entities' => $entities,
        'branches' => $branches
    ]);
}

    
//     public function storeOrUpdate(Request $request, $id = null)
// {
//     $request->validate([
//         'page_id' => 'required|exists:content_register,id',
//         'company_id' => 'required|exists:company,company_id',
//         'entity_id' => 'required|exists:company_entity,company_entity_id',
//         'branch_id' => 'required|exists:company_branch,branch_entity_id',
//     ]);

//     $data = $request->only(['page_id', 'company_id', 'entity_id', 'branch_id']);

//     // Build the header_details array from form inputs
//     $headerDetails = [];
//     if ($request->has('header_labels')) {
//         foreach ($request->header_labels as $label) {
//             $headerDetails[$label] = ($request->header_options[$label] === 'yes') ? 'required' : '';
//         }
//     }

//     // Store as JSON string in DB
//     $data['header_details'] = json_encode($headerDetails);

//     if ($id) {
//         $companycontent = CompanyContentRegister::findOrFail($id);
//         $companycontent->update($data);
//         return redirect()->route('Company-content-register.index')->with('success', 'Content Register updated successfully');
//     } else {
//         CompanyContentRegister::create($data);
//         return redirect()->route('Company-content-register.index')->with('success', 'Content Register created successfully');
//     }
// }
public function storeOrUpdate(Request $request, $id = null)
{
    $request->validate([
        'page_id' => 'required|exists:content_register,id',
        'company_id' => 'required|exists:company,company_id',
        'entity_id' => 'required|exists:company_entity,company_entity_id',
        'branch_id' => 'required|exists:company_branch,branch_entity_id',
    ]);

    $data = $request->only(['page_id', 'company_id', 'entity_id', 'branch_id']);

    // Build the header_details array from form inputs
    $headerDetails = [];
    if ($request->has('header_labels')) {
        foreach ($request->header_labels as $label) {
            $headerDetails[$label] = ($request->header_options[$label] === 'yes') ? 'required' : '';
        }
    }

    $data['header_details'] = json_encode($headerDetails);

    // Check if a record already exists with same page_id, company_id, entity_id, and branch_id
    $existing = CompanyContentRegister::where('page_id', $data['page_id'])
        ->where('company_id', $data['company_id'])
        ->where('entity_id', $data['entity_id'])
        ->where('branch_id', $data['branch_id'])
        ->where('status', '!=', 0); // only check active ones
       
    if ($id) {
        $existing->where('id', '!=', $id); // exclude current record if editing
    }

    $existingRecord = $existing->first();

    if ($existingRecord) {
        // Get the page name for the message
        $pageName = ContentRegister::find($data['page_id'])->page_name ?? 'this page';
        $companyName = CompanyModel::find($data['company_id'])->company_name ?? 'this company';
        
        return redirect()->back()->with('error', "A content register for the page '$pageName' already exists for '$companyName'. Please edit the existing one.");
        
    }

    if ($id) {
        $companycontent = CompanyContentRegister::findOrFail($id);
        $companycontent->update($data);
        return redirect()->route('Company-content-register.index')->with('success', 'Content Register updated successfully');
    } else {
        CompanyContentRegister::create($data);
        return redirect()->route('Company-content-register.index')->with('success', 'Content Register created successfully');
    }
}

public function destroy($content)
{
    try {
        // Find the content by ID
        $content = CompanyContentRegister::findOrFail($content);

        // Check if the content is already inactive
        if ($content->status == 0) {
            return redirect()->route('Company-content-register.index')
                ->with('success', 'The content-register is already inactive.');
        }

        // Mark the content as inactive
        $content->status = 0;
        $content->save();

        return redirect()->route('Company-content-register.index')
            ->with('success', 'The record has been deactivated successfully.');

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return redirect()->route('Company-content-register.index')
            ->with('error', 'Content-register record not found.');
    } catch (\Illuminate\Database\QueryException $e) {
        return redirect()->route('Company-content-register.index')
            ->with('error', 'Database error: ' . $e->getMessage());
    } catch (\Exception $e) {
        return redirect()->route('Company-content-register.index')
            ->with('error', 'An unexpected error occurred: ' . $e->getMessage());
    }
}



}
