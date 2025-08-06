<?php

namespace App\Http\Controllers;
use App\Models\ContractLabour;
use Illuminate\Http\Request;
use App\Exports\ContractLabourSampleExcel;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ContentRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\UploadNotificationController;


use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Models\User;
use App\Exports\UnmatchedEmployeesExport;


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
    
        // Get the uploaded file
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName(); // Unique file name
        $file->storeAs('uploads', $fileName, 'public');
    
        // Load the Excel file into an array
        $rows = Excel::toArray([], $file);
        $sheet = $rows[0] ?? [];
    
        // Remove completely empty rows
        $sheet = array_filter($sheet, function ($row) {
            return collect($row)->filter()->isNotEmpty();
        });
    
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }
    
        // Get and clean headers
        $headers = array_filter(array_map('trim', $sheet[0]), function ($header) {
            return $header !== '';
        });
    
        // Get expected headers from ContentRegister
        $contentRegister = ContentRegister::select('header_details')
            ->where('page_name', 'contract-labour')
            ->where('is_active', 1)
            ->first();
    
        if (!$contentRegister) {
            return back()->withErrors(['error' => 'Content register not found or inactive.']);
        }
    
        $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
    
        // Validate headers match
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
        }
    
        // Format data
        $formattedData = [];
        foreach (array_slice($sheet, 1) as $row) {
            $row = array_map('trim', array_slice($row, 0, count($headers)));
            $formattedData[] = array_combine($headers, $row);
        }
    
        $allSuccess = true;
        $failures = [];

        foreach ($formattedData as $rowData) {
            $startdate = $this->parseExcelDate($rowData['CONTRACT_START_DATE'] ?? null);
            $endDate = $this->parseExcelDate($rowData['CONTRACT_END_DATE'] ?? null);

            $contract_labour_details = [
                'company_id' => $companyId,
                'company_entity_id' => $entityId,
                'branch_entity_id' => $branchId,
                'contract_labour_name' => $rowData['CONTRACT_LABOUR_NAME'] ?? '',
                'contract_labour_address' => $rowData['CONTRACT_LABOUR_ADDRESS'] ?? '',
                'contract_start_date' => $startdate,
                'contract_end_date' => $endDate,
                'nature_of_work' => $rowData['NATURE_OF_WORK'] ?? '',
                'no_of_contract_workmen_employed' => $rowData['NO_OF_CONTRACT_WORKMEN_EMPLOYED'] ?? 0,
                'no_of_days_worked' => $rowData['NO_OF_DAYS_WORKED'] ?? 0,
                'no_of_mandays_worked' => $rowData['NO_OF_MANDAYS_WORKED'] ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $inserted = DB::table('contract_labour')->insert($contract_labour_details);

            if (!$inserted) {
                $allSuccess = false;
                $failures[] = $rowData['CONTRACT_LABOUR_NAME'] ?? 'Unknown Name';
            }
        }

        // Final status
        if ($allSuccess) {
            return redirect()->back()->with('success', 'File uploaded and all rows inserted successfully.');
        } else {
            return redirect()->back()->with('error', 'Some rows failed to insert: ' . implode(', ', $failures));
        }

    
    }
    




    /**
     * Parse Excel date (either Excel numeric or string format)
     */
    private static function parseExcelDate($value)
    {
        if (is_numeric($value)) {
            return Carbon::createFromDate(1899, 12, 30)->addDays((int)$value)->format('Y-m-d');
        }
    
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
    
    public function downloadContractLabour()
    {
        return Excel::download(new ContractLabourSampleExcel, 'sample_contract_labour_format.xlsx');
    }

    public function processUpload($filePath, $formData, $userId)
        {
           $fileName = basename($filePath); // gets "1754121447_AFPL.xlsx"

            // Build the real full path
            $fullPath = public_path('storage/new_common_uploads/' . $fileName);

            if (!file_exists($fullPath)) {
                throw new \Exception("File not found at: $fullPath");
            }

            // Read all sheets data from Excel file
            $allSheetsData = Excel::toArray([], $fullPath);

            // Flatten all sheets rows into a single array of rows
            $data = collect($allSheetsData)->flatten(1)->toArray();

            $request = Request::create('', 'POST', [
                'file'          => $data,
                'companySelect' => $formData['companySelect'],
                'entitySelect'  => $formData['entitySelect'],
                'branchSelect'  => $formData['branchSelect'],
                'date_range'    => $formData['date_range'],
            ]);

            $companyId = $request->input('companySelect');
            $entityId = $request->input('entitySelect');
            $branchId = $request->input('branchSelect');
            $ease_compliance_date = $request->input('date_range');

            $file = $request->input('file');

            $headers = array_filter(array_map('trim', $file[0]), function ($header) {
                return $header !== '';
            });

            // Get expected headers from ContentRegister
            $contentRegister = ContentRegister::select('header_details')
                ->where('page_name', 'contract-labour')
                ->where('is_active', 1)
                ->first();

            if (!$contentRegister) {
                return back()->withErrors(['error' => 'Content register not found or inactive.']);
            }

            $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);

            // Validate headers match
            if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
                return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
            }

            $formattedData = [];
            foreach (array_slice($file, 1) as $row) {
                $row = array_map(fn($val) => trim((string)$val), array_slice($row, 0, count($headers)));
                $formattedData[] = array_combine($headers, $row);
            }

            $filteredArray = array_filter($formattedData, fn($row) => collect($row)->filter()->isNotEmpty());

            $insertCount = 0;
            $updateCount = 0;

            foreach ($filteredArray as $rowData) {
                $startDate = $this->parseExcelDate($rowData['CONTRACT_START_DATE'] ?? null);
                $endDate = $this->parseExcelDate($rowData['CONTRACT_END_DATE'] ?? null);

                $contract_labour_details = [
                    'company_id' => $companyId,
                    'company_entity_id' => $entityId,
                    'branch_entity_id' => $branchId,
                    'contract_labour_name' => $rowData['CONTRACT_LABOUR_NAME'] ?? '',
                    'contract_labour_address' => $rowData['CONTRACT_LABOUR_ADDRESS'] ?? '',
                    'contract_start_date' => $startDate,
                    'contract_end_date' => $endDate,
                    'nature_of_work' => $rowData['NATURE_OF_WORK'] ?? '',
                    'no_of_contract_workmen_employed' => $rowData['NO_OF_CONTRACT_WORKMEN_EMPLOYED'] ?? 0,
                    'no_of_days_worked' => $rowData['NO_OF_DAYS_WORKED'] ?? 0,
                    'no_of_mandays_worked' => $rowData['NO_OF_MANDAYS_WORKED'] ?? 0,
                    'updated_at' => now(),
                ];

                // Check if record exists (based on branch_entity_id + name + start_date)
                $existing = DB::table('contract_labour')->where([
                    ['branch_entity_id', '=', $branchId],
                    ['contract_labour_name', '=', $rowData['CONTRACT_LABOUR_NAME'] ?? ''],
                    ['contract_start_date', '=', $startDate],
                ])->first();

                if ($existing) {
                    DB::table('contract_labour')->where('contract_labour_id', $existing->contract_labour_id)->update($contract_labour_details);
                    $updateCount++;
                } else {
                    $contract_labour_details['created_at'] = now();
                    DB::table('contract_labour')->insert($contract_labour_details);
                    $insertCount++;
                }
            }


            $notification = new UploadNotificationController();
            $notification->sendNotificationWithReport(null, $insertCount, $updateCount, $userId, "Contract Labour Register", $companyId, $entityId, $branchId);

            // Send upload summary email

        }



}
