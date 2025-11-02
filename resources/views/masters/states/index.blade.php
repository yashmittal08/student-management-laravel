@extends('layouts.app')

@section('content')
<div class="container">
    <h2>State Master</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('states.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="mb-3">
            <label for="country_id" class="form-label">Select Country</label>
            <select name="country_id" id="country_id" class="form-control" required>
                <option value="">-- Select Country --</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">State Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Add State</button>
    </form>

    <h4>Existing States</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Country</th>
                <th>State</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($states as $state)
                <tr>
                    <td>{{ $state->id }}</td>
                    <td>{{ $state->country->name }}</td>
                    <td>{{ $state->name }}</td>
                    <td>
                        <form action="{{ route('states.destroy', $state->id) }}" method="POST" onsubmit="return confirm('Delete this state?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
