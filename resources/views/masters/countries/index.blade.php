@extends('layouts.app')

@section('title', 'Country Master')
@section('page-title', 'Country Master')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Country Master</h5>
        </div>

        <div class="card-body">
            <!-- Add Country Form -->
            <form action="{{ route('countries.store') }}" method="POST" class="row g-3 mb-4">
                @csrf
                <div class="col-md-6">
                    <label for="name" class="form-label">Country Name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter country name" required>
                </div>
                <div class="col-md-6">
                    <label for="code" class="form-label">Country Code</label>
                    <input type="text" name="code" id="code" class="form-control" placeholder="Enter country code (e.g., IN, US)" required>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success px-4">Add Country</button>
                </div>
            </form>

            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Country Table -->
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Country Name</th>
                        <th>Country Code</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($countries as $country)
                        <tr>
                            <td>{{ $country->id }}</td>
                            <td>{{ $country->name }}</td>
                            <td>{{ $country->code }}</td>
                            <td>
                                <form action="{{ route('countries.destroy', $country->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this country?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No countries found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
