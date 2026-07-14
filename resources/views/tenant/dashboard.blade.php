@extends('tenant.layouts.app')

@section('title','Dashboard')

@section('content')

<h2>Dashboard</h2>

<div class="card shadow">

    <div class="card-body">

        <h3>{{ $user->name }}</h3>

        <p>{{ $user->email }}</p>

        <p>{{ $schema }}</p>

    </div>

</div>

@endsection