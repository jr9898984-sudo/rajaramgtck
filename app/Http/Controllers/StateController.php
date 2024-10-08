<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use App\Models\State;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index()
    {
        // Retrieve all states and pass to the view
        $data['page'] = "states.states_list";
        $data['zones'] = Zone::with('states')->get();
        $data['states'] = State::all();
        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        // Show the form for creating a new state
        $data['page'] = "states.add_states";
        return view('admin-main-view')->with($data);
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'state_name' => 'required|string|max:255|unique:states,state_name,' . $request->state_id, // Ensure state name is unique, ignoring current record if updating
        ]);
    
        // Check if state_id is provided for updating
        if ($request->state_id) {
            // Find the existing state by ID and update it
            $state = State::findOrFail($request->state_id);
            $state->update($request->all());
            
            return redirect()->route('state.index')->with('success', 'State updated successfully.');
        } else {
            // Create a new state with the validated data
            State::create($request->all());
    
            return redirect()->route('state.index')->with('success', 'State created successfully.');
        }
    }

    public function show(string $id)
    {
        // Show the form for editing the specified state
        $data['page'] = "states.add_states"; 
        $data['edit'] = $id;
        $data['stateData'] = State::find($id);
        return view('admin-main-view')->with($data);
    }

    public function destroy(State $state)
    {
        // Delete the state
        $state->delete();

        return redirect()->route('state.index')->with('success', 'State deleted successfully.');
    }
}
