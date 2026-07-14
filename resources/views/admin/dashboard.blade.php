@extends('admin.layouts.app')

@section('title','Admin Dashboard')

@section('content')

<h2>Welcome Super Admin</h2>

<hr>

<a href="{{ route('tenants.index') }}" class="btn btn-primary">
    Manage Tenants
</a>

<form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
    @csrf
    <button class="btn btn-danger">
        Logout
    </button>
</form>

@endsection