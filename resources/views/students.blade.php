@extends('layouts.app')

@section('title', 'Students')
@section('page-title', 'Students List')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2>👨‍🎓 Students List</h2>
    <a href="{{ url('/students/create') }}" style="background:#00bcd4; color:white; padding:8px 14px; border-radius:5px; text-decoration:none;">
        ➕ Add Student
    </a>
</div>

{{-- Success message --}}
@if(session('success'))
    <p style="color:green; font-weight:bold;">{{ session('success') }}</p>
@endif

@if($students->isEmpty())
    <p>No students found.</p>
@else
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; background:white; border-collapse: collapse;">
        <thead style="background-color:#00bcd4; color:white;">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->dob ?? '-' }}</td>
                    <td>{{ $student->gender ?? '-' }}</td>
                    <td>
                        <a href="{{ url('/students/'.$student->id) }}" style="color:#00bcd4; margin-right:5px;">View</a>
                        <a href="{{ url('/students/'.$student->id.'/edit') }}" style="color:#28a745; margin-right:5px;">Edit</a>
                        <form action="{{ url('/students/'.$student->id.'/delete') }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#dc3545; color:white; border:none; padding:4px 8px; border-radius:4px; cursor:pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
