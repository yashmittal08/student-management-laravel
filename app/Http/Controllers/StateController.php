<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\State;
use App\Models\Country;

class StateController extends Controller
{
    // Show all states
    public function index()
    {
        $states = State::with('country')->get();
        $countries = Country::all();
        return view('masters.states.index', compact('states', 'countries'));
    }

    // Store a new state
    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|unique:states,name|max:100',
        ]);

        State::create([
            'country_id' => $request->country_id,
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'State added successfully!');
    }

    // Delete a state
    public function destroy($id)
    {
        $state = State::findOrFail($id);
        $state->delete();

        return redirect()->back()->with('success', 'State deleted successfully!');
    }
}
