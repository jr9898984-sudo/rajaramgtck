<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRegister;
use App\Models\StateWiseAllForms;
use App\Models\PayRegister;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\State;


use Illuminate\Support\Facades\DB;


class FormUController extends Controller
{
     protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function formU(Request $request)
    {
        $data['page'] = "FormU.formU_list";
    
        // Fetch company hierarchy
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
    
        // Get the filter inputs
        $companySelect = $request->input('company');
        $entitySelect = $request->input('entity');
        $branchSelect = $request->input('branch');
        $state_id = $request->input('state');
        $month_data = $request->input('month');
    
        // Ensure month data exists before parsing
        if ($month_data) {
            $date = Carbon::parse($month_data);
            $year = $date->year;
            $month = $date->month;
        }
    
        // Build Query
        $query = AttendanceRegister::join('pay_register', function ($join) {
            $join->on('pay_register.branch_entity_id', '=', 'attendance_register.branch_entity_id')
                 ->whereRaw('YEAR(pay_register.monthly_start_date) = YEAR(attendance_register.monthly_start_date)'); 
        })
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
        ->join('company', 'company.company_id', '=', 'company_branch.company_id')
        ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
        ->where('attendance_register.is_active', 1)
        ->where('pay_register.is_active', 1)
        ->select(
            'company.company_name',
            'states.state_name',
            'states.id as state_id',
            'company_branch.branch_name',
            'company_branch.branch_prefix',
            'attendance_register.branch_entity_id',
            \DB::raw('YEAR(attendance_register.monthly_start_date) as attendance_year'),
            \DB::raw('YEAR(pay_register.monthly_start_date) as pay_register_year')
        )
        ->groupBy(
            'states.state_name',
            'states.id',
            'company_branch.branch_name',
            'attendance_register.branch_entity_id',
            \DB::raw('YEAR(attendance_register.monthly_start_date)'),
            \DB::raw('YEAR(pay_register.monthly_start_date)')
        )
        ->orderBy('states.state_name')
        ->orderBy('attendance_year', 'desc')
        ->orderBy('company_branch.branch_name');
    
        // **Apply Filters**
        if ($branchSelect) {
            $query->where('company_branch.branch_entity_id', $branchSelect);
        }
        if ($state_id) {
            $query->where('company_branch.branch_state_id', $state_id);
        }
    
        // **Fetch Results**
        $formu = $query->get();
    
        // Collect state IDs
        $collectid = collect($formu->pluck('state_id'));
    
        // Fetch forms associated with states
        $stateWiseForms = StateWiseAllForms::whereIn('state_id', $collectid)
            ->where('form_prefix', 'LIKE', '%FU%') // Filtering for "Form U"
            ->select('state_id', 'form_prefix', 'form_name','function_url_name') 
            ->get()
            ->groupBy('state_id');
    
        // Process and structure the data
        $data['FormuData'] = $formu->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms) {
    
            $stateForms = $stateWiseForms[$stateId] ?? collect();
            $firstForm = $stateForms->first(); // Get the first matching form
            return [
                'state_id' => $stateId,
                'state_name' => $branches->first()->state_name,
                'branches' => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($firstForm, $stateId, $branches) {
                    return $branchData->map(function ($formu) use ($firstForm, $stateId, $branches) {
                        // Replace "Granary" in the form name with the actual company name
                        $form_name = isset($firstForm->form_name)
                            ? str_replace('Granary', $formu->company_name ?? '', $firstForm->form_name)
                            : '';
    
                        return [
                            'form_prefix' => $firstForm->form_prefix ?? null,
                            'form_name' => !empty($form_name) ? $form_name : '',
                            'function_url_name' => $firstForm->function_url_name ?? null,
                            'branch_entity_id' => $formu->branch_entity_id,
                            'branch_name' => $formu->branch_name,
                            'company_name' => $formu->company_name,
                            'branch_prefix' => $formu->branch_prefix,
                            'year' => Carbon::createFromFormat('Y', $formu->attendance_year)->format('Y'),
                            'state_id' => $stateId,
                            'state_name' => $branches->first()->state_name,
                        ];
                    });
                }),
            ];
        });
    
        return view('admin-main-view', $data);
    }
}    
    
