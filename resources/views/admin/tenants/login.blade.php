<!DOCTYPE html>
<html>
<head>
    <title>Tenant Login</title>
</head>
<body>

    <h2>Tenant Login</h2>

    <h3>Schema : {{ $schema }}</h3>

    <form method="POST" action="{{ route('tenant.authenticate', $schema) }}">
        @csrf

        <p>
            <input type="email" name="email" placeholder="Email">
        </p>

        <p>
            <input type="password" name="password" placeholder="Password">
        </p>

        <button type="submit">
            Login
        </button>

    </form>

</body>
</html>