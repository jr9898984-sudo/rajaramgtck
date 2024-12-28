<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SalaryComponentsModel;
use Illuminate\Http\Request;

class SalaryComponentController extends Controller
{
    public function index()
    {
        // Set the page for the view
        $data['page'] = "payrolls.add_salary_component";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['page'] = "payrolls.add_salary_component";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $component_id = null)
    {      
        $validated = $request->validate([
            'payroll_id' => 'required',
            'component_type' => 'required',
            'amount' => 'required',
        ]);

        if ($component_id) {
            $component = SalaryComponentsModel::findOrFail($component_id);
            $component->update($validated);
            $message = 'Salary Component updated successfully!';
        } else {
            SalaryComponentsModel::create($validated);
            $message = 'Salary Component successfully!';
        }
        return redirect()->route('salary-componenets.index')->with('success', $message);
    }

}
