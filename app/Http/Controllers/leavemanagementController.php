<?php

namespace App\Http\Controllers;
use App\Models\leave_management;
use Illuminate\Http\Request;

class leavemanagementController extends Controller
{
    //
    
/**
     * Display a list of leave policies.
     */
    public function index()
    {
        // Set the page for the view
        $data['page'] = "leave management.leave_management_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['page'] = "leave management.add_leave_management";
        return view('admin-main-view')->with($data);
    }
    public function storeOrUpdate(Request $request, $leave_id = null)
    {
        
        $validated = $request->validate([
            'employee_id'=> 'required',
            'leave_type' => 'required|string|max:50',  // Assuming leave_type is a string with a max length of 50
            'start_date' => 'required|date',    // Ensure start_date is a valid date
            'end_date' => 'required|date|after_or_equal:start_date', // Ensure end_date is a valid date and not earlier than start_date
            'approval_status' => 'required', // Assuming approval_status is an integer (0 or 1)
        ]);
        
        if ($leave_id) {

            $leavePolicy = leave_management::findOrFail($leave_id);
            $leavePolicy->update($validated);
            $message = 'Leave management updated successfully!';
        } else {
            leave_management::create($validated);
            $message = 'Leave management created successfully!';
        }

        return redirect()->route('leavemanage.index')->with('success', $message);
    }


}
