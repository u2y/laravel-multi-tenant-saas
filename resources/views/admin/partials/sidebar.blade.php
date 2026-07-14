<div class="sidebar">

    <h4 class="sidebar-title">
        Admin Panel
    </h4>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        🏠 Dashboard
    </a>

    <a href="{{ route('tenants.index') }}"
       class="{{ request()->routeIs('tenants.*') ? 'active' : '' }}">
        👥 Manage Tenants
    </a>

    <form action="{{ route('admin.logout') }}" method="POST" class="mt-4">
        @csrf

        <button class="btn btn-danger w-100">
            🚪 Logout
        </button>
    </form>

</div>