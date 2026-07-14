@php
    $user = Auth::guard('tenant')->user();
@endphp

<nav class="navbar navbar-dark bg-dark px-4">

    <a class="navbar-brand">
        Tenant Panel
    </a>

    @if($user)
        <span class="text-white">
            Welcome, {{ $user->name }}
        </span>
    @endif

</nav>