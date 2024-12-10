<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PayrollModel;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        // Set the page for the view
        $data['page'] = "payrolls.payroll_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['page'] = "payrolls.add_payroll";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $payroll_id = null)
    {      
        $validated = $request->validate([
            'employee_id' => 'required',
            'payroll_month' => 'required',
            'gross_salary' => 'required',
            'deductions' => 'required|string|max:50',
            'net_salary' => 'required|integer',
            'pay_date' => 'nullable|date_format:Y-m',
        ]);

        if ($payroll_id) {
            $payroll = PayrollModel::findOrFail($payroll_id);
            $payroll->update($validated);
            $message = 'Payroll updated successfully!';
        } else {
            PayrollModel::create($validated);
            $message = 'Payroll created successfully!';
        }
        return redirect()->route('payroll.index')->with('success', $message);
    }

    public function destroy($payroll)
    {
        try {
            // Find the leave policy by ID
            $payroll = PayrollModel::findOrFail($payroll);
    
            // Check if the policy is already inactive
            if ($payroll->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('leave-policies.index')->with('success', 'The payroll is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $payroll->is_active = 0;
            $payroll->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('payroll.index')->with('success', 'The payroll has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('payroll.index')->with('error', 'payroll not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('payroll.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('payroll.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }

}
