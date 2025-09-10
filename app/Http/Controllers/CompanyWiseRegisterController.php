<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyWiseRegister;
use App\Models\CompanyBranch;
use App\Models\StateWiseRegisterOption;

class CompanyWiseRegisterController extends Controller
{

    protected $CompanyHierarchyController;
    public function index()
    {
        $registers = CompanyWiseRegister::with(['branch.entity.company', 'stateWiseRegisterOption'])->get();
        $grouped = [];
        foreach ($registers as $register) {
            $company = $register->branch->entity->company->company_name ?? '-';
            $entity = $register->branch->entity->entity_name ?? '-';
            $branch = $register->branch->branch_name ?? '-';
            $branchId = $register->branch->branch_entity_id ?? null;
            if ($branchId) {
                $grouped[$company][$entity][$branchId]['branch_name'] = $branch;
                $grouped[$company][$entity][$branchId]['registers'][] = $register->stateWiseRegisterOption->register_name ?? '-';
            }
        }
        return view('admin-main-view', [
            'page' => 'company_wise_register.index',
            'grouped' => $grouped
        ]);
    }

    public function create()
    {
        $states = \DB::table('states')->where('is_active', 1)->get();
        $companies = \DB::table('company')->where('is_active', 1)->get();
        $entities = \DB::table('company_entity')->where('is_active', 1)->get();
        $isEdit = false;
        $branches = CompanyBranch::all();
        $options = StateWiseRegisterOption::where('is_active', 1)->get();
        return view('admin-main-view', [
            'page' => 'company_wise_register.create',
            'states' => $states,
            'companies' => $companies,
            'entities' => $entities,
            'isEdit' => $isEdit,
            'branches' => $branches,
            'options' => $options
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:company_branch,branch_entity_id',
            'state_wise_register_option_id' => 'required|array',
            'state_wise_register_option_id.*' => 'exists:state_wise_register_option,id',
        ]);
        foreach ($request->state_wise_register_option_id as $registerId) {
            CompanyWiseRegister::create([
                'branch_id' => $request->branch_id,
                'state_wise_register_option_id' => $registerId,
            ]);
        }
        return redirect()->route('company_wise_register.index')->with('success', 'Registers saved.');
    }

    public function edit($id)
    {
        // $id is branch_id for multi-select
        $branch = CompanyBranch::where('branch_entity_id', $id)->firstOrFail();
        $states = \DB::table('states')->where('is_active', 1)->get();
        $companies = \DB::table('company')->where('is_active', 1)->get();
        $entities = \DB::table('company_entity')->where('is_active', 1)->get();
        $branches = CompanyBranch::where('company_entity_id', $branch->company_entity_id)->get();
        $options = StateWiseRegisterOption::where('is_active', 1)->get();
        $selectedRegisters = CompanyWiseRegister::where('branch_id', $id)->pluck('state_wise_register_option_id')->toArray();
        $register = [
            'branch_entity_id' => $branch->branch_entity_id,
            'branch_name' => $branch->branch_name,
            'company_entity_id' => $branch->company_entity_id,
            'selected_registers' => $selectedRegisters
        ];
        return view('admin-main-view', [
            'page' => 'company_wise_register.create',
            'states' => $states,
            'companies' => $companies,
            'entities' => $entities,
            'register' => $register,
            'branches' => $branches,
            'options' => $options
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'branch_id' => 'required|exists:company_branch,branch_entity_id',
            'state_wise_register_option_id' => 'required|array',
            'state_wise_register_option_id.*' => 'exists:state_wise_register_option,id',
        ]);
        // Delete old registers for this branch
        CompanyWiseRegister::where('branch_id', $request->branch_id)->delete();
        // Save new registers
        foreach ($request->state_wise_register_option_id as $registerId) {
            CompanyWiseRegister::create([
                'branch_id' => $request->branch_id,
                'state_wise_register_option_id' => $registerId,
            ]);
        }
        return redirect()->route('company_wise_register.index')->with('success', 'Registers updated.');
    }

    public function destroy($id)
    {
        $register = CompanyWiseRegister::findOrFail($id);
        $register->delete();
        return redirect()->route('company_wise_register.index')->with('success', 'Register deleted.');
    }
}
