<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\CityController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/*
| Home & Welcome
*/
Route::get('/', fn() => view('welcome'));
Route::get('/welcome', fn() => view('welcome_test'));

/*
| Auth Routes
*/
Route::get('/signup', [AuthController::class, 'showSignupForm']);
Route::post('/signup', [AuthController::class, 'signup']);
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
| Dashboard
*/
Route::get('/dashboard', function () {
    if (!session()->has('user_id')) {
        return redirect('/login');
    }
    return view('dashboard');
});

/*
| Students Routes (Protected)
*/
Route::middleware('web')->group(function () {

    Route::get('/students', function () {
        if (!session()->has('user_id')) return redirect('/login');
        $students = User::orderBy('id', 'desc')->get();
        return view('students', compact('students'));
    });

    Route::get('/students/create', fn() => session()->has('user_id') ? view('add_student') : redirect('/login'));

    Route::post('/students/store', function (Request $request) {
        if (!session()->has('user_id')) return redirect('/login');

        $request->validate([
            'roll_no' => 'required|string|max:50|unique:users,roll_no',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|string|max:10',
            'dob' => 'required|date',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'mobile_no' => 'required|digits:10|unique:users,mobile_no',
            'email' => 'required|email|unique:users,email',
            'correspondence_address' => 'required|string|max:500',
            'country' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'pincode' => 'required|string|max:20',
            'student_image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $request->hasFile('student_image')
            ? $request->file('student_image')->store('student_images', 'public')
            : null;

        User::create([
            'roll_no' => $request->roll_no,
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'name' => trim($request->first_name . ' ' . ($request->middle_name ?? '') . ' ' . $request->last_name),
            'gender' => $request->gender,
            'dob' => $request->dob,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'mobile_no' => $request->mobile_no,
            'phone' => $request->mobile_no,
            'email' => $request->email,
            'correspondence_address' => $request->correspondence_address,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'student_image' => $imagePath,
            'password' => bcrypt('password123'),
        ]);

        return redirect('/students')->with('success', 'Student added successfully!');
    });

    Route::get('/students/{id}', fn($id) =>
        session()->has('user_id')
            ? view('view_student', ['student' => User::findOrFail($id)])
            : redirect('/login')
    );

    Route::get('/students/{id}/edit', fn($id) =>
        session()->has('user_id')
            ? view('edit_student', ['student' => User::findOrFail($id)])
            : redirect('/login')
    );

    Route::put('/students/{id}', function (Request $request, $id) {
        if (!session()->has('user_id')) return redirect('/login');

        $student = User::findOrFail($id);

        $request->validate([
            'roll_no' => 'required|string|max:50|unique:users,roll_no,' . $student->id,
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|string|max:10',
            'dob' => 'required|date',
            'student_image' => 'nullable|image|max:2048',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'mobile_no' => 'required|digits:10|unique:users,mobile_no,' . $student->id,
            'email' => 'required|email|unique:users,email,' . $student->id,
            'correspondence_address' => 'required|string|max:500',
            'country' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'pincode' => 'required|string|max:20',
        ]);

        if ($request->hasFile('student_image')) {
            $imagePath = $request->file('student_image')->store('student_images', 'public');
            $student->student_image = $imagePath;
        }

        $student->fill($request->only([
            'roll_no', 'first_name', 'middle_name', 'last_name', 'gender', 'dob',
            'father_name', 'mother_name', 'mobile_no', 'email', 'correspondence_address',
            'country', 'state', 'city', 'pincode'
        ]))->save();

        return redirect('/students')->with('success', 'Student updated successfully!');
    });

    Route::delete('/students/{id}/delete', function ($id) {
        if (!session()->has('user_id')) return redirect('/login');
        $student = User::findOrFail($id);
        if ($student->student_image) {
            Storage::disk('public')->delete($student->student_image);
        }
        $student->delete();
        return redirect('/students')->with('success', 'Student deleted successfully!');
    });
});

/*
| Masters Routes (Country, State, City)
*/
// ✅ Country Routes
Route::get('/countries', [CountryController::class, 'index'])->name('countries.index');
Route::post('/countries/store', [CountryController::class, 'store'])->name('countries.store');
Route::delete('/countries/delete/{id}', [CountryController::class, 'destroy'])->name('countries.destroy');

// ✅ State Routes
Route::get('/states', [StateController::class, 'index'])->name('states.index');
Route::post('/states/store', [StateController::class, 'store'])->name('states.store');
Route::delete('/states/delete/{id}', [StateController::class, 'destroy'])->name('states.destroy');

// ✅ City Routes
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::post('/cities/store', [CityController::class, 'store'])->name('cities.store');
Route::delete('/cities/delete/{id}', [CityController::class, 'destroy'])->name('cities.destroy');

// Dynamic dropdown routes (AJAX)
Route::get('/get-states/{country_id}', function ($country_id) {
    $states = \App\Models\State::where('country_id', $country_id)->get();
    return response()->json($states);
});

Route::get('/get-cities/{state_id}', function ($state_id) {
    $cities = \App\Models\City::where('state_id', $state_id)->get();
    return response()->json($cities);
});

/*
| Location Dropdown (AJAX)
*/
Route::get('/get-countries', [LocationController::class, 'getCountries']);
Route::get('/get-states/{country_id}', [LocationController::class, 'getStates']);
Route::get('/get-cities/{state_id}', [LocationController::class, 'getCities']);
