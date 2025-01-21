<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\NewNotificationSkillsModel;
use App\Models\State;
use Illuminate\Http\Request;

class NewNotificationSkilledController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    public function index()
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['skills']= NewNotificationSkillsModel::join('states', 'states.id', '=', 'new_notification_skilled_wages.state_id')
        ->select('states.state_name','new_notification_skilled_wages.*') // Explicitly select 'state_name' from the 'states' table
        ->where('new_notification_skilled_wages.is_active', 1) // Specify the table for 'is_active'
        ->get();
        $data['page'] = 'complianceRegister.compliance_skills_list';
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['states'] = State::select('id as state_id', 'state_name')->get();
        $new_notification_id = $request->query('new_notification_id');
        if ($new_notification_id) {
            $query = NewNotificationSkillsModel::join('states', 'states.id', '=', 'new_notification_skilled_wages.state_id')
            ->select('states.state_name','new_notification_skilled_wages.*') // Explicitly select 'state_name' from the 'states' table
            ->where('new_notification_skilled_wages.is_active', 1) // Specify the table for 'is_active'
            ->get();
            
            $data['skills'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = 'complianceRegister.add_compliance_skills_wages';
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $new_notification_id = null)
    {
        $validated = $request->validate([
            'state_id' =>'required',
            'notification_date' => 'required|date',
            'highly_skilled' => 'required|string',
            'skilled' => 'required|string',
            'semi_skilled' => 'required|string',
            'unskilled' => 'required|string',
        ]);
        if ($new_notification_id) {
            $skills = NewNotificationSkillsModel::findOrFail($new_notification_id);
            $skills->update($validated);
            $message = 'Skilled Wages updated successfully!';
        } else {
            NewNotificationSkillsModel::create($validated);
            $message = 'New Skilled Wages added successfully!';
        }

        return redirect()->route('new-skills.index')->with('success', $message);
    }

    public function destroy($skillswages)
    {
        try {
            // Find the leave policy by ID
            $skillswages = NewNotificationSkillsModel::findOrFail($skillswages);
    
            // Check if the policy is already inactive
            if ($skillswages->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('suspension.index')->with('success', 'The Suspension is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $skillswages->is_active = 0;
            $skillswages->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('new-skills.index')->with('success', 'The Suspension record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('new-skills.index')->with('error', 'Suspension record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('new-skills.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('new-skills.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }

}
