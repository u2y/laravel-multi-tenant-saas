@extends('tenant.layouts.app')

@section('title', 'Submit Task')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Task Submission</h3>
        </div>

        <div class="card-body">

            <form method="POST"
                  action="{{ route('tenant.submissions.store', $schema) }}">

                @csrf

                <input type="hidden"
                       name="task_id"
                       value="{{ $task->id }}">

                <div class="mb-3">

                    <label class="form-label">
                        Task
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ $task->title }}"
                           readonly>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Comment
                    </label>

                    <textarea
                        name="comment"
                        class="form-control"
                        rows="5"
                        placeholder="Enter your submission">{{ old('comment') }}</textarea>

                    @error('comment')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                <button class="btn btn-success">
                    Submit Task
                </button>

                <a href="{{ route('tenant.tasks.index', $schema) }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>

@endsection