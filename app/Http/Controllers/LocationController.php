<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\State;
use App\Models\City;

class LocationController extends Controller
{
    // Fetch all countries
    public function getCountries()
    {
        $countries = Country::select('id', 'name')->get();
        return response()->json($countries);
    }

    // Fetch states by country
    public function getStates($countryId)
    {
        $states = State::where('country_id', $countryId)->select('id', 'name')->get();
        return response()->json($states);
    }

    // Fetch cities by state
    public function getCities($stateId)
    {
        $cities = City::where('state_id', $stateId)->select('id', 'name')->get();
        return response()->json($cities);
    }
}
