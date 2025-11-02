@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <h1>Welcome, {{ session('user_name') }}</h1>
    <p>You are successfully logged in!</p>
@endsection
