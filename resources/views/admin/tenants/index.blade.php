@extends('admin.layouts.app')

@section('title', 'Tenant List')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h3 class="mb-0">
                Tenant List
            </h3>

            <a href="{{ route('tenants.create') }}"
               class="btn btn-light">
                + Create Tenant
            </a>

        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Schema</th>
                            <th>Status</th>
                             <th width="180">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($tenants as $tenant)

                            <tr>

                                <td>{{ $tenant->id }}</td>

                                <td>{{ $tenant->name }}</td>

                                <td>{{ $tenant->company_name }}</td>

                                <td>{{ $tenant->email }}</td>

                                <td>{{ $tenant->schema_name }}</td>

                                <td>
                                    @if($tenant->status)
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                  <td>

        <a href="{{ route('tenants.edit', $tenant->id) }}"
           class="btn btn-warning btn-sm">
            Edit
        </a>

        <form action="{{ route('tenants.destroy', $tenant->id) }}"
              method="POST"
              class="d-inline">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Are you sure you want to delete this tenant?')">
                Delete
            </button>

        </form>

    </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center">
                                    No Tenant Found
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection