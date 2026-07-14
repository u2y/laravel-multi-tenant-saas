@extends('admin.layouts.app')

@section('title','Edit Tenant')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h3 class="mb-0">Edit Tenant</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('tenants.update',$tenant->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Tenant Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name',$tenant->name) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Company Name</label>

                    <input type="text"
                           name="company_name"
                           class="form-control"
                           value="{{ old('company_name',$tenant->company_name) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email',$tenant->email) }}">
                </div>

                <button class="btn btn-success">
                    Update Tenant
                </button>

                <a href="{{ route('tenants.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>

@endsection