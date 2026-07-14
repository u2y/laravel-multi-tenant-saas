@extends('tenant.layouts.app')

@section('title', 'Task List')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white d-flex justify-content-between">

        <h3 class="mb-0">
            Task List
        </h3>

        <a href="{{ route('tenant.tasks.create',$schema) }}"
           class="btn btn-light">
            Add Task
        </a>

    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>

            @forelse($tasks as $task)

                <tr>

                    <td>{{ $task->id }}</td>

                    <td>{{ $task->title }}</td>

                    <td>{{ $task->description }}</td>

                    <td>
                        <button
                            class="btn btn-sm status-btn {{ $task->status == 'completed' ? 'btn-success' : 'btn-warning' }}"
                            data-id="{{ $task->id }}">

                            {{ ucfirst($task->status) }}

                        </button>
                    </td>

                   <td>
    <div class="d-flex gap-2">

        <a href="{{ route('tenant.tasks.edit',[$schema,$task->id]) }}"
           class="btn btn-warning btn-sm">
            Edit
        </a>

        <a href="{{ route('tenant.submissions.create',[$schema,$task->id]) }}"
           class="btn btn-success btn-sm">
            Submit
        </a>

        <form method="POST"
              action="{{ route('tenant.tasks.destroy',[$schema,$task->id]) }}">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Are you sure?')">
                Delete
            </button>

        </form>

    </div>
</td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        No Task Found
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection


@push('js')

<script>
$('.status-btn').click(function () {

    if (!confirm('Are you sure you want to change the task status?')) {
        return;
    }

    let button = $(this);
    let id = button.data('id');

    $.ajax({
        url: '/tenant/{{ $schema }}/tasks/' + id + '/status',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },

        success: function (response) {

            if(response.status == 'completed'){

                button.removeClass('btn-warning')
                      .addClass('btn-success')
                      .text('Completed');

            }else{

                button.removeClass('btn-success')
                      .addClass('btn-warning')
                      .text('Pending');

            }

        }

    });

});
</script>

@endpush