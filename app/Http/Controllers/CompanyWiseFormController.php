<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyWiseForm;
use App\Models\CompanyBranch;
use App\Models\StateWiseForm;

class CompanyWiseFormController extends Controller
{
    public function index()
    {
        $forms = CompanyWiseForm::with(['branch', 'stateWiseForm'])->get();
        return view('admin-main-view', [
            'page' => 'company_wise_form.index',
            'forms' => $forms
        ]);
    }

    public function create()
    {
        $states = \DB::table('states')->where('is_active', 1)->get();
        $companies = \DB::table('company')->where('is_active', 1)->get();
        $entities = \DB::table('company_entity')->where('is_active', 1)->get();
        $branches = CompanyBranch::all();
        $options = StateWiseForm::where('is_active', 1)->get();
        return view('admin-main-view', [
            'page' => 'company_wise_form.create',
            'states' => $states,
            'companies' => $companies,
            'entities' => $entities,
            'branches' => $branches,
            'options' => $options
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:company_branch,branch_entity_id',
            'state_wise_form_id' => 'required|exists:state_wise_forms,id',
        ]);
        CompanyWiseForm::create($request->only(['branch_id', 'state_wise_form_id']));
        return redirect()->route('company_wise_form.index')->with('success', 'Form saved.');
    }

    public function edit($id)
    {
        $states = \DB::table('states')->where('is_active', 1)->get();
        $companies = \DB::table('company')->where('is_active', 1)->get();
        $form = CompanyWiseForm::query()
            ->leftJoin('company_branch', 'company_branch.branch_entity_id', '=', 'company_wise_form.branch_id')
            ->leftJoin('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->leftJoin('company', 'company.company_id', '=', 'company_entity.company_id')
            ->select('company_wise_form.*',
                'company_branch.branch_name',
                'company_branch.company_entity_id',
                'company_entity.entity_name',
                'company_entity.company_id',
                'company.company_name')
            ->where('company_wise_form.id', $id)
            ->firstOrFail();
        $branches = CompanyBranch::where('company_entity_id', $form->company_entity_id ?? null)->get();
        $entities = \DB::table('company_entity')->where('company_id', $form->company_id ?? null)->get();
        $options = StateWiseForm::where('is_active', 1)->get();
        return view('admin-main-view', [
            'page' => 'company_wise_form.create',
            'states' => $states,
            'companies' => $companies,
            'entities' => $entities,
            'form' => $form,
            'branches' => $branches,
            'options' => $options
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'branch_id' => 'required|exists:company_branch,branch_entity_id',
            'state_wise_form_id' => 'required|exists:state_wise_forms,id',
        ]);
        $form = CompanyWiseForm::findOrFail($id);
        $form->update($request->only(['branch_id', 'state_wise_form_id']));
        return redirect()->route('company_wise_form.index')->with('success', 'Form updated.');
    }

    public function destroy($id)
    {
        $form = CompanyWiseForm::findOrFail($id);
        $form->delete();
        return redirect()->route('company_wise_form.index')->with('success', 'Form deleted.');
    }
}
