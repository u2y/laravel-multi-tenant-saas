@extends('tenant.layouts.app')

@section('title', 'Submission List')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h3 class="mb-0">
                Submission List
            </h3>

            <a href="{{ route('tenant.tasks.index', $schema) }}"
               class="btn btn-light">
                ← Back to Tasks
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
                            <th>Task</th>
                            <th>Comment</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($submissions as $submission)

                        <tr>

                            <td>{{ $submission->id }}</td>

                            <td>{{ $submission->task->title }}</td>

                            <td>{{ $submission->comment }}</td>

                            <td>

                                @if($submission->status == 'approved')

                                    <span class="badge bg-success">
                                        Approved
                                    </span>

                                @elseif($submission->status == 'rejected')

                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center">
                                No Submission Found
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