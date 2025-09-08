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
        $registers = CompanyWiseRegister::with(['branch', 'stateWiseRegisterOption'])->get();
        return view('admin-main-view', [
            'page' => 'company_wise_register.index',
            'registers' => $registers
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
            'state_wise_register_option_id' => 'required|exists:state_wise_register_option,id',
        ]);
        CompanyWiseRegister::create($request->only(['branch_id', 'state_wise_register_option_id']));
        return redirect()->route('company_wise_register.index')->with('success', 'Register saved.');
    }

    public function edit($id)
    {
        $states = \DB::table('states')->where('is_active', 1)->get();
        $companies = \DB::table('company')->where('is_active', 1)->get();
        $register = CompanyWiseRegister::query()
            ->leftJoin('company_branch', 'company_branch.branch_entity_id', '=', 'company_wise_register.branch_id')
            ->leftJoin('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->leftJoin('company', 'company.company_id', '=', 'company_entity.company_id')
            ->select('company_wise_register.*',
                'company_branch.branch_name',
                'company_branch.company_entity_id',
                'company_entity.entity_name',
                'company_entity.company_id',
                'company_branch.branch_state_id as state_id',
                'company.company_name')
            ->where('company_wise_register.id', $id)
            ->firstOrFail();
        $branches = CompanyBranch::where('company_entity_id', $register->company_entity_id ?? null)->get();
        $entities = \DB::table('company_entity')->where('company_id', $register->company_id ?? null)->get();
        $options = StateWiseRegisterOption::where('is_active', 1)->get();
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
            'state_wise_register_option_id' => 'required|exists:state_wise_register_option,id',
        ]);
        $register = CompanyWiseRegister::findOrFail($id);
        $register->update($request->only(['branch_id', 'state_wise_register_option_id']));
        return redirect()->route('company_wise_register.index')->with('success', 'Register updated.');
    }

    public function destroy($id)
    {
        $register = CompanyWiseRegister::findOrFail($id);
        $register->delete();
        return redirect()->route('company_wise_register.index')->with('success', 'Register deleted.');
    }
}
