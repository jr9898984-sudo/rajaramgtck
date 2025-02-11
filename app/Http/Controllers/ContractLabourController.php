<?php

namespace App\Http\Controllers;
use App\Models\ContractLabour;
use Illuminate\Http\Request;
use App\Exports\ContractLabourSampleExcel;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ContentRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ContractLabourController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function index(Request $request)
    {
        $data['modelPopFiles'] = [
            'contractLabours.contract_labour_uploadFile_pop_up',

        ];
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $query = ContractLabour::join('company', 'company.company_id', '=', 'contract_labour.company_id')
        ->join('company_entity', 'company_entity.company_entity_id', '=', 'contract_labour.company_entity_id')
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'contract_labour.branch_entity_id')
        ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->where('contract_labour.is_active', 1)
        ->select(
            'contract_labour.*',
            'company.company_name',
            'company_entity.entity_name',
            'company_branch.branch_name',
            'company_branch.branch_entity_id',
            'states.state_name','company_branch.branch_prefix'
        );
        if ($request->filled('branch')) {
            $query->where('contract_labour.branch_entity_id', $request->get('branch'));
        }
        $data['labour'] = $query->get();
        $data['page'] = "contractLabours.contract_labour_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $contract_labour_id = $request->query('contract_labour_id');
        
        if ($contract_labour_id) {
            $query = ContractLabour::join('company', 'company.company_id', '=', 'contract_labour.company_id')
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'contract_labour.company_entity_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'contract_labour.branch_entity_id')
            ->where('contract_labour.contract_labour_id', $contract_labour_id)
            ->where('contract_labour.is_active', 1)
            ->select(
                'contract_labour.*',
                'company.company_name',
                'company_entity.entity_name',
                'company_branch.branch_name',
            );
        
            $data['labour'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = "contractLabours.add_contract_labour";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $contract_labour_id = null)
    {
        $validated = $request->merge([
            'company_id' => $request->input('company'),
            'company_entity_id' => $request->input('entity'),
            'branch_entity_id' => $request->input('branch'),
        ])->validate([
            'company_id' => 'required|integer',
            'company_entity_id' => 'required|integer',
            'branch_entity_id' => 'required|integer',
            'contract_labour_name' => 'nullable|string|max:255',
            'contract_labour_address' => 'nullable|string|max:255',
            'contract_start_date' => 'nullable|date',
            'contract_end_date' => 'nullable|date|after_or_equal:contract_start_date',
            'nature_of_work' => 'nullable|string|max:255',
            'no_of_contract_workmen_employed' => 'nullable|integer|min:0',
            'no_of_days_worked' => 'nullable|integer|min:0',
            'no_of_mandays_worked' => 'nullable|integer|min:0',
        ]);

        if ($contract_labour_id) {
            $labour = ContractLabour::findOrFail($contract_labour_id);
            $labour->update($validated);
            $message = 'Contract Labour updated successfully!';
        } else {
            ContractLabour::create($validated);
            $message = 'Contract Labour details Added successfully!';
        }

        return redirect()->route('contract-labour.index')->with('success', $message);
    }

    public function destroy($labour)
    {
        try {
            // Find the leave policy by ID
            $labour = ContractLabour::findOrFail($labour);
    
            // Check if the policy is already inactive
            if ($labour->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('contract-labour.index')->with('success', 'The Contract Labour is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $labour->is_active = 0;
            $labour->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('contract-labour.index')->with('success', 'The Contract Labour record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('contract-labour.index')->with('error', 'Contract Labour record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('contract-labour.index')->with('error', 'Contract Labour error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('contract-labour.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }

    public function uploadContractFile(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
    ]);

    // Extract company, entity, and branch from the form
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');

    // Check if the file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $extension = $file->getClientOriginalExtension();

    // Store the uploaded file
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $file);
    $sheet = $rows[0] ?? []; // Assuming single sheet

    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with('error', 'The file must contain a header row and at least one data row.');
    }
    
    // Extract headers (First row)
    $headers = array_map('trim', $sheet[0]);     
    
     // Filter date and non-date columns
     $dateColumnsExcel = array_filter($headers, fn($header) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $header));
     $nonDateColumnsExcel = array_diff($headers, $dateColumnsExcel);
     
     // Merge headers: non-date first, followed by date columns
     $totalHeaders = array_merge($nonDateColumnsExcel, $dateColumnsExcel);
        $contentRegisterValues = [];
        $contentRegister = ContentRegister::where('page_name', 'contract-labour')
            ->where('is_active', '1')
            ->first();

        if ($contentRegister) {
            // Convert model to array and store values
            foreach ($contentRegister->toArray() as $key => $value) {
                $contentRegisterValues[] = $value;
            }
        }
        
        $decodedContents = [];
        
        // Decode JSON content and store in the array
        foreach ($contentRegisterValues as $content) {
            $decodedContent = json_decode($content, true);
            $decodedContents[] = $decodedContent;
        }

        $decodedOneContents = [];
        
        // Process the third entry from decoded contents (assuming it's a multidimensional array)
        foreach ($decodedContents[2] as $contentOne) {
            $decodedOneContents[] = $contentOne;
        }

        $decodedContentsValues = [];
        $decodedHeaders = [];
        
        // Loop through the decoded content and extract headers and values
        foreach ($decodedOneContents as $index => $value) {
            if ($index === 0) {
                $decodedHeaders = array_keys($value); // Get the headers (keys)
            }
            $decodedContentsValues[] = $value; // Store the entire row of values
        }
          

        // Separate keys and values for better handling
        $separatedKeys = [];
        $separatedValues = [];
        
        foreach ($decodedContentsValues as $entry) {
            $separatedKeys[] = array_keys($entry);   // Get the keys (headers)
            $separatedValues[] = array_values($entry); // Get the values for that entry
        }
        
        // Ensure decoded headers are not empty
        if (empty($decodedHeaders)) {
            return back()->with('error', 'No headers found in the sample file.');
        }
        
        // Check for mismatched columns between the Excel data and the decoded content
        $mismatchedColumns = array_diff($nonDateColumnsExcel, $decodedHeaders);
        $mismatchedColumns = array_filter($mismatchedColumns, function($value) {
            return !empty($value);
        });

        if ($mismatchedColumns) {
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(',', $mismatchedColumns));
        }

   
    

    try {
        foreach (array_slice($sheet, 1) as $row) {
            $rowData = array_combine($headers, $row); // Combine headers with row data

            $startdate = isset($rowData['CONTRACT_START_DATE']) ? Carbon::parse($rowData['CONTRACT_START_DATE'])->format('Y-m-d') : null;
            $enddDate = isset($rowData['CONTRACT_END_DATE']) ? Carbon::parse($rowData['CONTRACT_END_DATE'])->format('Y-m-d') : null;
            // Prepare data for insertion or updating
            $contract_labour_details = [
                'company_id' => $companyId,
                'company_entity_id' => $entityId,
               'branch_entity_id' => $branchId,
                'contract_labour_name' => $rowData['CONTRACT_LABOUR_NAME'],
                'contract_labour_address' => $rowData['CONTRACT_LABOUR_ADDRESS'],
                'contract_start_date' => $startdate,
                'contract_end_date' => $enddDate,
                'nature_of_work' => $rowData['NATURE_OF_WORK'],
                'no_of_contract_workmen_employed' => $rowData['NO_OF_CONTRACT_WORKMEN_EMPLOYED'],
                'no_of_days_worked' => $rowData['NO_OF_DAYS_WORKED'],
                'no_of_mandays_worked' => $rowData['NO_OF_MANDAYS_WORKED'],
            ];
            // Check if record exists and update, otherwise insert
            DB::table('contract_labour')->insert($contract_labour_details);

            
        }

        // Redirect with success message
        return redirect()->back()->with('success', 'File uploaded and processed successfully.');

    } catch (\Exception $e) {
        Log::error('Error during processing: ' . $e->getMessage());
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred. Please try again later.']);
    }

}
    public function downloadContractLabour()
    {
        return Excel::download(new ContractLabourSampleExcel, 'sample_contract_labour_format.xlsx');
    }


}
