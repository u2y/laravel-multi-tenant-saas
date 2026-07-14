@extends('tenant.layouts.app')

@section('title', 'Add Task')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white">
        <h3>Add Task</h3>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tenant.tasks.store', $schema) }}">

            @csrf

            <div class="mb-3">
                <label class="form-label">Title</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       placeholder="Enter Task Title"
                       value="{{ old('title') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

                <select name="status" class="form-select">

                    <option value="pending">Pending</option>

                    <option value="complete">Complete</option>

                </select>
            </div>

            <button class="btn btn-success">
                Save Task
            </button>

            <a href="{{ route('tenant.tasks.index', $schema) }}"
               class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>

</div>

@endsection