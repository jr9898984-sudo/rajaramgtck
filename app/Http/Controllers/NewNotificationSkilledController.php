<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\NewNotificationSkillsModel;
use App\Models\State;
use Illuminate\Http\Request;
use App\Exports\SkillWagesSampleExcel;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ContentRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\MismatchedEmployeeExport;
use Illuminate\Support\Facades\Log;


use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Models\User;

class NewNotificationSkilledController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    public function index()
    {
        $data['modelPopFiles'] = [
            'complianceRegister.skill_wages_uplaodFile_pop_up'
        ];
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['skills']= NewNotificationSkillsModel::join('states', 'states.id', '=', 'new_notification_skilled_wages.state_id')
        ->select('states.state_name','new_notification_skilled_wages.*') // Explicitly select 'state_name' from the 'states' table
        ->where('new_notification_skilled_wages.is_active', 1) // Specify the table for 'is_active'
        ->get();
        $data['page'] = 'complianceRegister.compliance_skills_list';
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['states'] = State::select('id as state_id', 'state_name')->get();
        $new_notification_id = $request->query('new_notification_id');
        if ($new_notification_id) {
            $query = NewNotificationSkillsModel::join('states', 'states.id', '=', 'new_notification_skilled_wages.state_id')
            ->select('states.state_name','new_notification_skilled_wages.*') // Explicitly select 'state_name' from the 'states' table
            ->where('new_notification_skilled_wages.is_active', 1) // Specify the table for 'is_active'
            ->get();
            
            $data['skills'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = 'complianceRegister.add_compliance_skills_wages';
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $new_notification_id = null)
    {
        $validated = $request->validate([
            'state_id' =>'required',
            'notification_date' => 'required|date',
            'highly_skilled' => 'required|string',
            'skilled' => 'required|string',
            'semi_skilled' => 'required|string',
            'unskilled' => 'required|string',
        ]);
        if ($new_notification_id) {
            $skills = NewNotificationSkillsModel::findOrFail($new_notification_id);
            $skills->update($validated);
            $message = 'Skilled Wages updated successfully!';
        } else {
            NewNotificationSkillsModel::create($validated);
            $message = 'New Skilled Wages added successfully!';
        }

        return redirect()->route('new-skills.index')->with('success', $message);
    }

    public function destroy($skillswages)
    {
        try {
            // Find the leave policy by ID
            $skillswages = NewNotificationSkillsModel::findOrFail($skillswages);
    
            // Check if the policy is already inactive
            if ($skillswages->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('suspension.index')->with('success', 'The Suspension is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $skillswages->is_active = 0;
            $skillswages->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('new-skills.index')->with('success', 'The Suspension record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('new-skills.index')->with('error', 'Suspension record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('new-skills.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('new-skills.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }

    public function downloadSkillsSample()
    {
        return Excel::download(new SkillWagesSampleExcel, 'sample_skills_ranges_format.xlsx');
    }

    public function uploadSkillsFile(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
    ]);

    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();

    // Store the uploaded file
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $file);
    $sheet = $rows[0] ?? []; // Assuming a single sheet

    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with(['error'=>'The file must contain a header row and at least one data row.']);
    }

    $headers = array_map('trim', $sheet[0]);

    // Fetch expected headers
    $contentRegister = ContentRegister::where('page_name', 'compliance-skill-wages-range')->where('is_active', 1)->first();
   
    if (!$contentRegister) {
        return back()->withErrors(['error' => 'Content register not found or inactive.']);
    }

    $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
    if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
        return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
    }



    try {
      
        foreach (array_slice($sheet, 1) as $row) {
            $rowData = array_combine($headers, $row);
            $stateId = DB::table('states')
                ->where('state_name', $rowData['STATE'])
                ->value('id');
            $skill_wages_details = [
                'state_id' => $stateId,
                'highly_skilled' => $rowData['HIGHLY_SKILLED_RANGE'],
                'skilled' => $rowData['SKILLED_RANGE'],
                'semi_skilled' => $rowData['SEMI_SKILLED_RANGE'],
                'unskilled' => $rowData['UNSKILLED_RANGE'],
            ];

            // Handle Other Date Fields
            $dateFields = [
                'NOTIFICATION_DATE' => 'notification_date',
            ];

            foreach ($dateFields as $excelColumn => $arrayKey) {
                if (!empty($rowData[$excelColumn])) {
                    if (is_numeric($rowData[$excelColumn])) {
                        $skill_wages_details[$arrayKey] = Date::excelToDateTimeObject($rowData[$excelColumn])->format('Y-m-d');
                    } else {
                        try {
                            $skill_wages_details[$arrayKey] = Carbon::parse($rowData[$excelColumn])->format('Y-m-d');
                        } catch (\Exception $e) {
                            $skill_wages_details[$arrayKey] = null;
                        }
                    }
                } else {
                    $skill_wages_details[$arrayKey] = null;
                }
            }
            // Insert or update the record
            DB::table('new_notification_skilled_wages')->insert(
                $skill_wages_details
            );
        }

        return redirect()->back()->with('success', 'File uploaded and processed successfully.');

    } catch (\Exception $e) {
        Log::error('Error during processing: ' . $e->getMessage());
        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    }
}



    public function processUpload($filePath, $formData, $userId)
    {
        $fullPath = public_path('storage/' . $filePath);

        if (!file_exists($fullPath)) {
            throw new \Exception("File not found at path: $fullPath");
        }

        // Load Excel data
        $allSheetsData = Excel::toArray([], $fullPath);
        $data = collect($allSheetsData)->flatten(1)->toArray();

        if (empty($data) || count($data) < 2) {
            return redirect()->back()->withErrors(['error' => 'Excel file is empty or has no data rows.']);
        }

        // Simulate request
        $request = Request::create('', 'POST', array_merge($formData, ['file' => $data]));

        $file = $request->input('file');
        $headers = array_filter(array_map('trim', $file[0]), fn($header) => $header !== '');

        // Validate headers
        $contentRegister = ContentRegister::where('page_name', 'compliance-skill-wages-range')->where('is_active', 1)->first();

        if (!$contentRegister) {
            return redirect()->back()->withErrors(['error' => 'Content register not found or inactive.']);
        }

        $expectedHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);

        if (array_diff($expectedHeaders, $headers) || array_diff($headers, $expectedHeaders)) {
            return redirect()->back()->withErrors(['error' => 'Excel headers do not match the expected format.']);
        }

        $insertCount = 0;
        $updateCount = 0;

        try {

               $formattedData = [];
            foreach (array_slice($file, 1) as $row) {
                $row = array_map(fn($val) => trim((string)$val), array_slice($row, 0, count($headers)));
                $formattedData[] = array_combine($headers, $row);
            }

            $filteredArray = array_filter($formattedData, fn($row) => collect($row)->filter()->isNotEmpty());

            foreach ($filteredArray as $rowData) {
              
                if (!$rowData || empty($rowData['STATE'])) continue;

                $stateId = DB::table('states')->where('state_name', $rowData['STATE'])->value('id');
                if (!$stateId) continue;

                $notificationDate = null;

                if (!empty($rowData['NOTIFICATION_DATE'])) {
                    if (is_numeric($rowData['NOTIFICATION_DATE'])) {
                        $notificationDate = Date::excelToDateTimeObject($rowData['NOTIFICATION_DATE'])->format('Y-m-d');
                    } else {
                        try {
                            $notificationDate = Carbon::parse($rowData['NOTIFICATION_DATE'])->format('Y-m-d');
                        } catch (\Exception $e) {
                            $notificationDate = null;
                        }
                    }
                }

                $skillWageData = [
                    'state_id' => $stateId,
                    'highly_skilled' => $rowData['HIGHLY_SKILLED_RANGE'] ?? null,
                    'skilled' => $rowData['SKILLED_RANGE'] ?? null,
                    'semi_skilled' => $rowData['SEMI_SKILLED_RANGE'] ?? null,
                    'unskilled' => $rowData['UNSKILLED_RANGE'] ?? null,
                    'notification_date' => $notificationDate,
                    'is_active' => 1,
                ];

                // Check for existing record
                $existing = DB::table('new_notification_skilled_wages')
                    ->where('state_id', $stateId)
                    ->where('notification_date', $notificationDate)
                    ->first();

                if ($existing) {
                    DB::table('new_notification_skilled_wages')
                        ->where('new_notification_id', $existing->new_notification_id)
                        ->update($skillWageData);
                    $updateCount++;
                } else {
                    DB::table('new_notification_skilled_wages')->insert($skillWageData);
                    $insertCount++;
                }
            }

            // Send email notification to uploader
            $user = User::find($userId);
            if ($user && !empty($user->email)) {
                Mail::raw(
                    "New Notification upload completed successfully.\nInserted records: $insertCount\nUpdated records: $updateCount.",
                    function ($message) use ($user) {
                        $message->to($user->email)->subject('New Notification Upload Success');
                    }
                );
            }

        } catch (\Exception $e) {
            Log::error('Upload processing error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'An error occurred while processing the file.']);
        }
    }

}
