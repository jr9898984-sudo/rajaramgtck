<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use App\Models\State;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index()
    {
        // Retrieve all active states along with their zones
        $data['page'] = "states.states_list";
        $data['states'] = State::with('zone') // Load the zone relationship
            ->where('is_active', 1)
            ->whereHas('zone', function ($query) {
                $query->where('is_active', 1); // Ensure the zone is active
            })
            ->orderBy('state_name', 'asc') // Order states by state_name in ascending order
            ->get();
        
        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        // Show the form for creating a new state
        $data['page'] = "states.add_states";
        $data['zones'] = Zone::where('is_active', 1)->get();

        return view('admin-main-view')->with($data);
    }

    public function store(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'zone_id' => 'required|exists:zones,id',
            'state_name' => 'required|string|max:255',
        ]);

        // Check if it's an update or a new store
        if ($request->input('id') !== '0') {
            // Update the existing state
            $state = State::find($request->input('id'));
            if ($state) {
                $state->zone_id = $validatedData['zone_id'];
                $state->state_name = $validatedData['state_name'];
                $state->save();
                return redirect()->route('states.index')->with('success', 'State updated successfully!');
            }
        } else {
            // Create a new state
            State::create([
                'zone_id' => $validatedData['zone_id'],
                'state_name' => $validatedData['state_name'],
                'is_active' => 1, // Assuming new states are active by default
            ]);
            return redirect()->route('states.index')->with('success', 'State created successfully!');
        }

        return back()->withErrors(['msg' => 'An error occurred while saving the state.']);
    }

    public function show(string $id)
    {
        // Show the form for editing the specified state
        $data['page'] = "states.add_states"; 
        $data['zones'] = Zone::where('is_active', 1)->get();
        
        $state = State::with('zone')->where('id', $id)->where('is_active', 1)->first(); // Fetch the state

        if (!$state) {
            return redirect()->route('states.index')->withErrors(['msg' => 'State not found or is not active.']);
        }

        $data['edit'] = $id;
        $data['stateData'] = $state;

        return view('admin-main-view')->with($data);
    }

    public function destroy(State $state)
    {
        // Mark the state as inactive instead of deleting
        $state->update(['is_active' => 0]);

        return redirect()->route('states.index')->with('success', 'State deleted successfully.');
    }
}
