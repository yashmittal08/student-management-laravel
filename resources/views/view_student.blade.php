@extends('layouts.app')

@section('title', 'View Student')
@section('page-title', 'Student Details')

@section('content')
<div style="background:white; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); max-width:800px; margin:auto;">

    <h2>{{ $student->name }}</h2>

    <div style="margin-top:15px;">
        <strong>Roll Number:</strong> {{ $student->roll_no }}<br>
        <strong>Gender:</strong> {{ $student->gender }}<br>
        <strong>DOB:</strong> {{ $student->dob ?? '-' }}<br>
        <strong>Father's Name:</strong> {{ $student->father_name }}<br>
        <strong>Mother's Name:</strong> {{ $student->mother_name }}<br>
        <strong>Mobile:</strong> {{ $student->mobile_no }}<br>
        <strong>Email:</strong> {{ $student->email }}<br>
        <strong>Address:</strong> {{ $student->correspondence_address }}<br>
        <strong>Country:</strong> {{ $student->country }}<br>
        <strong>State:</strong> {{ $student->state }}<br>
        <strong>City:</strong> {{ $student->city }}<br>
        <strong>Pincode:</strong> {{ $student->pincode }}<br>
        @if($student->student_image)
            <strong>Image:</strong><br>
            <img src="{{ asset('storage/'.$student->student_image) }}" alt="Student Image" style="max-width:200px; margin-top:10px;">
        @endif
    </div>

    <div style="margin-top:20px;">
        <a href="/students/{{ $student->id }}/edit" style="background:#00bcd4; color:white; padding:8px 14px; border-radius:5px; text-decoration:none;">✏️ Edit Student</a>
        <a href="/students" style="margin-left:10px;">⬅️ Back to List</a>
    </div>

</div>
@endsection
