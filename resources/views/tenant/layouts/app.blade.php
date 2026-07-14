<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f6fa;
        }

        .sidebar{
            width:250px;
            min-height:100vh;
            background:#0d6efd;
        }

        .sidebar a{
            color:#fff;
            display:block;
            text-decoration:none;
            padding:15px 20px;
        }

        .sidebar a:hover{
            background:#084298;
        }

        .content{
            flex:1;
        }
        
    </style>

    @stack('css')
</head>

<body>

@include('tenant.partials.navbar')

<div class="d-flex">

    @include('tenant.partials.sidebar')

    <div class="content p-4">

        @yield('content')

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

@stack('js')

</body>
</html>