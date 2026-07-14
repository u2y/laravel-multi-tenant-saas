<div class="sidebar">

    <h4 class="text-center text-white py-4">
        Dashboard
    </h4>

    <a href="{{ route('tenant.dashboard',$schema) }}">
        Dashboard
    </a>

    <a href="{{ route('tenant.tasks.index',$schema) }}">
        Manage Tasks
    </a>

    <a href="{{ route('tenant.submissions.index',$schema) }}">
        Submission List
    </a>

    <form method="POST"
          action="{{ route('tenant.logout',$schema) }}">

        @csrf

        <button class="btn btn-danger m-3">
            Logout
        </button>

    </form>

</div>