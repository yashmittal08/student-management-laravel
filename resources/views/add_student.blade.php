@extends('layouts.app')

@section('title', 'Add Student')
@section('page-title', 'Add New Student')

@section('content')
<div style="background:white; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); max-width:800px; margin:auto;">

    <form action="{{ url('/students/store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Profile Section -->
        <h3 style="border-bottom:1px solid #ccc; padding-bottom:5px; margin-bottom:15px;">👤 Profile</h3>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <input type="text" name="roll_no" placeholder="Roll Number" required style="flex:1; padding:8px; margin-bottom:10px;">
            <input type="text" name="first_name" placeholder="First Name" required style="flex:1; padding:8px; margin-bottom:10px;">
            <input type="text" name="middle_name" placeholder="Middle Name" style="flex:1; padding:8px; margin-bottom:10px;">
            <input type="text" name="last_name" placeholder="Last Name" required style="flex:1; padding:8px; margin-bottom:10px;">
            <select name="gender" required style="flex:1; padding:8px; margin-bottom:10px;">
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
            <input type="file" name="student_image" accept="image/*" style="flex:1; padding:8px; margin-bottom:10px;">
        </div>

        <!-- Basic Information -->
        <h3 style="border-bottom:1px solid #ccc; padding-bottom:5px; margin-bottom:15px; margin-top:20px;">📝 Basic Information</h3>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <input type="text" name="father_name" placeholder="Father's Name" required style="flex:1; padding:8px; margin-bottom:10px;">
            <input type="text" name="mother_name" placeholder="Mother's Name" required style="flex:1; padding:8px; margin-bottom:10px;">
            <input type="date" name="dob" placeholder="Date of Birth" required style="flex:1; padding:8px; margin-bottom:10px;">
            <input type="text" name="mobile_no" placeholder="Mobile Number" required pattern="\d{10}" title="Enter 10 digit mobile number" style="flex:1; padding:8px; margin-bottom:10px;">
            <input type="email" name="email" placeholder="Email" required style="flex:1; padding:8px; margin-bottom:10px;">
        </div>

        <!-- Address Section -->
        <h3 style="border-bottom:1px solid #ccc; padding-bottom:5px; margin-bottom:15px; margin-top:20px;">🏠 Address Details</h3>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <input type="text" name="correspondence_address" placeholder="Correspondence Address" required style="flex:1; padding:8px; margin-bottom:10px;">

            <select name="country" id="country" required style="flex:1; padding:8px; margin-bottom:10px;">
                <option value="">Select Country</option>
            </select>

            <select name="state" id="state" required style="flex:1; padding:8px; margin-bottom:10px;">
                <option value="">Select State</option>
            </select>

            <select name="city" id="city" required style="flex:1; padding:8px; margin-bottom:10px;">
                <option value="">Select City</option>
            </select>

            <input type="text" name="pincode" placeholder="Pincode" required style="flex:1; padding:8px; margin-bottom:10px;">
        </div>

        <!-- Submit -->
        <div style="text-align:center; margin-top:20px;">
            <button type="submit" style="background:#00bcd4; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
                ➕ Add Student
            </button>
        </div>

        @if ($errors->any())
            <div style="color:red; margin-top:15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div style="color:green; margin-top:15px;">
                {{ session('success') }}
            </div>
        @endif
    </form>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    // Load countries
    $.get('/get-countries', function(data) {
        $('#country').empty().append('<option value="">Select Country</option>');
        $.each(data, function(key, value) {
            $('#country').append('<option value="'+ value.id +'">'+ value.name +'</option>');
        });
    });

    // On country change
    $('#country').on('change', function() {
        var countryID = $(this).val();
        $('#state').empty().append('<option value="">Select State</option>');
        $('#city').empty().append('<option value="">Select City</option>');
        if (countryID) {
            $.get('/get-states/' + countryID, function(data) {
                $.each(data, function(key, value) {
                    $('#state').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                });
            });
        }
    });

    // On state change
    $('#state').on('change', function() {
        var stateID = $(this).val();
        $('#city').empty().append('<option value="">Select City</option>');
        if (stateID) {
            $.get('/get-cities/' + stateID, function(data) {
                $.each(data, function(key, value) {
                    $('#city').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                });
            });
        }
    });

});
</script>
@endsection
