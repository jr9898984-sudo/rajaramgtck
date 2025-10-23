<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyWiseForm;
use App\Models\CompanyWiseRegister;
use App\Models\CompanyBranch;
use App\Models\StateWiseForm;
use App\Models\StateWiseRegisterOption;

class ViewFeaturesController extends Controller
{
    public function show($branchId)
    {
        $branch = CompanyBranch::findOrFail($branchId);
        // Forms
        $companyWiseForms = CompanyWiseForm::where('branch_id', $branchId)->with('stateWiseForm')->get();
        if ($companyWiseForms->isEmpty()) {
            $forms = StateWiseForm::where('state_id', $branch->branch_state_id)->get();
        } else {
            $forms = $companyWiseForms->pluck('stateWiseForm');
        }

            $formsByOccurrence = $forms
                ->filter(function ($form) {
                    return !empty($form->occurrence);
                })
                ->groupBy('occurrence');
        // Registers
        $companyWiseRegisters = CompanyWiseRegister::where('branch_id', $branchId)->with('stateWiseRegisterOption')->get();
        if ($companyWiseRegisters->isEmpty()) {
            $registers = StateWiseRegisterOption::where('state_id', $branch->branch_state_id)->orWhere('state_id', 0)->get();
        } else {
            $registers = $companyWiseRegisters->pluck('stateWiseRegisterOption');
        }

        return view('admin-main-view', [
            'branch' => $branch,
            'page' => 'view_features',
            'formsByOccurrence' => $formsByOccurrence,
            'forms' => $forms,
            'registers' => $registers
        ]);
    }
}
