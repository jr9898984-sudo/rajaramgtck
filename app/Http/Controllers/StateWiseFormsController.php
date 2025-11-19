<?php

namespace App\Http\Controllers;

use App\Models\StateWiseAllForms;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\State;


class StateWiseFormsController extends Controller
{
    //
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    public function index(Request $request)
    {
        // Fetch state-wise form data (assuming this method provides necessary data)
        $data['stateWiseFormsdata'] = $this->CompanyHierarchyController->getStateWiseForms();

        // Query to fetch data with filters applied
        $query = DB::table('state_wise_forms')
            ->select('state_wise_forms.*', 'states.state_name','states.id',
            DB::raw('COUNT(state_wise_forms.id) as form_count'))
            ->join('states', 'state_wise_forms.state_id', '=', 'states.id')
            ->where('state_wise_forms.is_active', 1)
            ->groupby('state_wise_forms.state_id');

        // Apply filters if present in request
        if ($request->filled('State')) {
            $query->where('state_wise_forms.state_id', $request->get('State'));
        }

        if ($request->filled('FormName')) {
            $query->where('state_wise_forms.id', $request->get('FormName'));
        }

        // Get the filtered results
        $data['statewise'] = $query->get();

        // View files to include
        $data['page'] = "StateWisePdf.state_wise_list";
        $data['includeFiles'] = "StateWisePdf.statewiseformsfliternation";
        $data['modelPopFiles'] = [
            'StateWisePdf.state_wise_form_modal_pop_up',
        ];
        // Return the main Blade view with the filtered data
        return view('admin-main-view', $data);
    }

    public function create(Request $request)
{
    // Fetch the companies for the view
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    // Fetch all states for the dropdown
    $data['states'] = DB::table('states')->get();  // Assuming you have a 'states' table

    $id = $request->query('id');

    if ($id) {
        // Fetch data only from state_wise_forms table
        $data['statewise'] = StateWiseAllForms::find($id);
        $data['edit'] = true;
    } else {
        $data['statewise'] = null; // Default to null if no id is provided
        $data['edit'] = false;
    }

    // Page identifier for the view
    $data['page'] = "StateWisePdf.add_state_wise_form";

    return view('admin-main-view')->with($data);
}


public function storeOrUpdate(Request $request)
{
    // Check if request has an ID (indicating an update)
    $id = $request->id ?? null;

    // Set validation rules
        $validated = $request->validate([
        'state_id' => 'required|exists:states,id',
        'form_name' => 'required|string|max:255',
        'form_prefix' => [
            'required',
            'string',
            'max:255',
            Rule::unique('state_wise_forms', 'form_prefix')->ignore($id) // ✅ Ignore unique check for the same record during update
        ],
        'html_form_name' => 'nullable|string|max:255',
        'directory_name' => 'nullable|string|max:255',
        'view_file_name' => 'nullable|string|max:255',
        'function_url_name' => 'nullable|string|max:255',
            'bulkss3pdfsave_functions'  => 'nullable|string|max:255',
            'occurrence' => [
                'nullable',
                Rule::in(['monthly','quarterly','half_yearly','yearly'])
            ],
              'paper_size' => [
                'nullable',
                Rule::in(['A1','A2','A3','A4'])
            ],
            'orientation' => [
                'nullable',
                Rule::in(['Portrait','Landscape'])
            ],
    ]);

    if ($id) {
        // Update existing record
        $form = StateWiseAllForms::findOrFail($id);
    $form->update($validated);
        $message = 'Form updated successfully!';
    } else {
        // Create new record
    $form = StateWiseAllForms::create($validated);
        $message = 'Form added successfully!';
    }

    return redirect()->route('statewise-form.index')->with('success', $message);
}



    public function destroy($id)
    {
        // Find the record and delete
        $statewiseForm = StateWiseAllForms::findOrFail($id); // Use your correct model
        $statewiseForm->update(['is_active' => 0]);

        return redirect()->route('statewise-form.index')->with('success', 'State wise form deleted successfully!');
    }

    public function getFormsByState(Request $request)
    {
        $stateId = $request->state_id;

        if (!$stateId) {
            return response()->json(['error' => 'No state ID provided'], 400);
        }

        $forms = DB::table('state_wise_forms')
            ->where('state_id', $stateId)
            ->where('is_active', 1)
            ->select('state_wise_forms.*')
            ->get();

        if ($forms->isEmpty()) {
            return response()->json([]); // Return empty array if no data
        }

        return response()->json($forms);
    }




}
