<?php

namespace App\Http\Controllers;

use App\Models\PayRegister;
use App\Models\AttendanceRegister;

use Illuminate\Http\Request;
use App\Http\Controllers\FormTpayrollController;
use App\Http\Controllers\FormTAttendanceController;
use Carbon\Carbon;

class AllPdfGenrationForms extends Controller
{
    protected $CompanyHierarchyController;
    protected $GeographicEntityController;
    protected $FormTAttendanceController;
    protected $FormTpayrollController;

    // Single constructor that injects all controllers
    public function __construct(GeographicEntityController $GeographicEntityController, 
                                CompanyHierarchyController $CompanyHierarchyController)
    {
        // Initialize all controllers
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    // Display the list of PDF generation forms
    public function generatePdforms()
    {
        // Specify the dynamic page to be included
        $data['page'] = "ALLPdfGenForm.all_pdf_generation_form";

        // Fetch active PayRegisters with their relationships
        $data['payRegisters'] = PayRegister::active()
            ->with(['empCompanyTable', 'company', 'branchEntity'])
            ->get();

        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        // Pass data to the view
        return view('admin-main-view')->with($data);
    }

    // Handle PDF generation form submission
    public function SetgeneratePdforms(Request $request)
    {
        // Get input data from the form submission
        $generateFormName = $request->input('genarate_form_name'); // Correct spelling: generate_form_name
        $companySelect = $request->input('companySelect');
        $entitySelect = $request->input('entitySelect');
        $branchSelect = $request->input('branchSelect');
        $dateRange = $request->input('date_range');

        // Replace 'to' with ' - ' if 'to' is used as the separator
        $dateRange = str_replace(' to ', ' - ', $dateRange);

        // Split the date range into start and end dates
        $dateParts = explode(' - ', $dateRange);

        if (count($dateParts) !== 2) {
            return back()->with('error', 'Invalid date range format. Please use the format "dd-mm-yyyy - dd-mm-yyyy".');
        }

        // Assign start and end dates
        [$starting_date, $ending_date] = $dateParts;

        // Clean the dates (remove extra spaces)
        $starting_date = trim($starting_date);
        $ending_date = trim($ending_date);

        $startDateCycle = Carbon::createFromFormat('Y-m-d', $starting_date)->format('Y-m-d');
        $endDateCycle = Carbon::createFromFormat('Y-m-d', $ending_date)->format('Y-m-d');

        if (!empty($generateFormName) && $generateFormName == "attendance-register") {
            $existingData = AttendanceRegister::where('monthly_start_date', $startDateCycle)
                ->where('monthly_end_date', $endDateCycle)
                ->where('branch_entity_id', $branchSelect)
                ->where('is_active', '1')
                ->exists();

            if (!$existingData) {
                return redirect()->route('pdf-generation-forms')->with('error', 'Date is mismatched.');
            }
        }
    }
}
