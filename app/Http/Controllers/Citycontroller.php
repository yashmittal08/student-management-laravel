<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\State;
use App\Models\Country;

class CityController extends Controller
{
    // Show all cities
    public function index()
    {
        $cities = City::with(['state', 'country'])->get();
        $countries = Country::all();
        $states = State::all();
        return view('masters.cities.index', compact('cities', 'countries', 'states'));
    }

    // Store a new city
    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'name' => 'required|unique:cities,name|max:100',
        ]);

        City::create([
            'country_id' => $request->country_id,
            'state_id' => $request->state_id,
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'City added successfully!');
    }

    // Delete a city
    public function destroy($id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        return redirect()->back()->with('success', 'City deleted successfully!');
    }
}
