<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;

class CountryController extends Controller
{
    // Show all countries
    public function index()
    {
        $countries = Country::orderBy('name')->get();
        return view('masters.countries.index', compact('countries'));
    }

    // Show form to add a new country (optional)
    public function create()
    {
        return view('masters.countries.create');
    }

    // Store a new country
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:countries,name|max:100',
            'code' => 'required|unique:countries,code|max:10',
        ]);

        Country::create([
            'name' => $request->name,
            'code' => strtoupper($request->code), // converts to uppercase automatically
        ]);

        return redirect()->back()->with('success', 'Country added successfully!');
    }

    // Delete a country
    public function destroy($id)
    {
        $country = Country::findOrFail($id);
        $country->delete();

        return redirect()->back()->with('success', 'Country deleted successfully!');
    }
}
