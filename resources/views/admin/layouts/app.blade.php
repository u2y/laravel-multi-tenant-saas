<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            margin:0;
            background:#f5f6fa;
        }

        .sidebar{
            position:fixed;
            left:0;
            top:56px;
            width:240px;
            height:100%;
            background:#212529;
        }

        .content{
            margin-left:240px;
            margin-top:70px;
            padding:20px;
        }
        .sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:#1f2937;
    padding:20px;
}

.sidebar h4{
    color:#fff;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    width:100%;
    color:#fff;
    text-decoration:none;
    padding:12px 15px;
    margin-bottom:10px;
    border-radius:8px;
    font-size:16px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#2563eb;
    color:#fff;
    padding-left:22px;
}

.sidebar a.active{
    background:#2563eb;
    color:#fff;
}

.sidebar form{
    margin-top:30px;
}

.sidebar button{
    width:100%;
    border-radius:8px;
}

.content{
    margin-left:270px;
    padding:30px;
}
    </style>
</head>

<body>

@include('admin.partials.navbar')

@include('admin.partials.sidebar')

<div class="content">
    @yield('content')
</div>

</body>
</html>