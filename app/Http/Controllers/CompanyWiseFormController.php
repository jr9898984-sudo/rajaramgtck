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
        // Get companies, branches, and assigned forms in one query
        $results = \DB::table('company')
            ->leftJoin('company_entity', 'company.company_id', '=', 'company_entity.company_id')
            ->leftJoin('company_branch', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->leftJoin('company_wise_form', 'company_branch.branch_entity_id', '=', 'company_wise_form.branch_id')
            ->leftJoin('state_wise_forms', 'company_wise_form.state_wise_form_id', '=', 'state_wise_forms.id')
            ->select(
                'company.company_id',
                'company.company_name',
                'company_branch.branch_entity_id',
                'company_branch.branch_name',
                'state_wise_forms.id as form_id',
                'state_wise_forms.form_name',
                'company_branch.branch_state_id as state_id'
            )
            ->orderBy('company_branch.branch_entity_id')
            ->get();

        // Group results by company and branch
        $companies = [];
            // Get companies, entities, branches, and assigned forms in one query
            $results = \DB::table('company')
                ->join('company_entity', 'company.company_id', '=', 'company_entity.company_id')
                ->join('company_branch', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
                ->leftJoin('company_wise_form', 'company_branch.branch_entity_id', '=', 'company_wise_form.branch_id')
                ->leftJoin('state_wise_forms', 'company_wise_form.state_wise_form_id', '=', 'state_wise_forms.id')
                ->select(
                    'company.company_id',
                    'company.company_name',
                    'company_entity.company_entity_id',
                    'company_entity.entity_name',
                    'company_branch.branch_entity_id',
                    'company_branch.branch_name',
                    'state_wise_forms.id as form_id',
                    'state_wise_forms.form_name'
                )
                ->orderBy('company.company_id')
                ->orderBy('company_entity.company_entity_id')
                ->orderBy('company_branch.branch_entity_id')
                ->get();

            // Group results by company, then entity, then branch
            $companies = [];
            foreach ($results as $row) {
                $companyId = $row->company_id;
                $entityId = $row->company_entity_id;
                $branchId = $row->branch_entity_id;
                if (!isset($companies[$companyId])) {
                    $companies[$companyId] = [
                        'company_id' => $row->company_id,
                        'company_name' => $row->company_name,
                        'entities' => []
                    ];
                }
                if ($entityId && !isset($companies[$companyId]['entities'][$entityId])) {
                    $companies[$companyId]['entities'][$entityId] = [
                        'company_entity_id' => $row->company_entity_id,
                        'entity_name' => $row->entity_name,
                        'branches' => []
                    ];
                }
                if ($branchId && !isset($companies[$companyId]['entities'][$entityId]['branches'][$branchId])) {
                    $companies[$companyId]['entities'][$entityId]['branches'][$branchId] = [
                        'branch_entity_id' => $row->branch_entity_id,
                        'branch_name' => $row->branch_name,
                        'forms' => []
                    ];
                }
                if ($branchId && $row->form_id) {
                    $companies[$companyId]['entities'][$entityId]['branches'][$branchId]['forms'][] = [
                        'form_id' => $row->form_id,
                        'form_name' => $row->form_name
                    ];
                }
            }

            return view('admin-main-view', [
                'page' => 'company_wise_form.index',
                'companies' => $companies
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
            'state_wise_form_id' => 'required|array',
            'state_wise_form_id.*' => 'exists:state_wise_forms,id',
        ]);
        foreach ($request->state_wise_form_id as $formId) {
            CompanyWiseForm::create([
                'branch_id' => $request->branch_id,
                'state_wise_form_id' => $formId,
            ]);
        }
        return redirect()->route('company_wise_form.index')->with('success', 'Forms saved.');
    }

    public function edit($id)
    {
        // $id is branch_id
        $branch = CompanyBranch::where('branch_entity_id', $id)->firstOrFail();
        $entity = \App\Models\CompanyEntity::where('company_entity_id', $branch->company_entity_id)->first();
        $company = $entity ? \App\Models\CompanyModel::where('company_id', $entity->company_id)->first() : null;

        $states = \DB::table('states')->where('is_active', 1)->get();
        $companies = \DB::table('company')->where('is_active', 1)->get();
        $entities = \DB::table('company_entity')->where('is_active', 1)->get();
        $branches = CompanyBranch::where('company_entity_id', $branch->company_entity_id)->get();
        $options = StateWiseForm::where('is_active', 1)->get();
        $assignedForms = CompanyWiseForm::where('branch_id', $id)->pluck('state_wise_form_id')->toArray();

        $form = [
            'branch_entity_id' => $branch->branch_entity_id,
            'branch_name' => $branch->branch_name,
            'branch_id' => $branch->branch_entity_id,
            'state_id' => $branch->branch_state_id,
            'company_entity_id' => $branch->company_entity_id,
            'entity_name' => $entity ? $entity->entity_name : '',
            'company_id' => $entity ? $entity->company_id : '',
            'company_name' => $company ? $company->company_name : '',
            'assigned_forms' => $assignedForms
        ];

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
            'state_wise_form_id' => 'required|array',
            'state_wise_form_id.*' => 'exists:state_wise_forms,id',
        ]);
        // Delete old forms for this branch
        CompanyWiseForm::where('branch_id', $request->branch_id)->delete();
        // Save new forms
        foreach ($request->state_wise_form_id as $formId) {
            CompanyWiseForm::create([
                'branch_id' => $request->branch_id,
                'state_wise_form_id' => $formId,
            ]);
        }
        return redirect()->route('company_wise_form.index')->with('success', 'Forms updated.');
    }

    public function destroy($id)
    {
        $form = CompanyWiseForm::findOrFail($id);
        $form->delete();
        return redirect()->route('company_wise_form.index')->with('success', 'Form deleted.');
    }
}
