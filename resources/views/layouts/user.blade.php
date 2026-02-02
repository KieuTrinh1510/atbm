<!DOCTYPE html>
<html>
<head>
    <title>User Panel</title>
    <style>
        body{font-family:Arial}
        .sidebar{
            width:200px;
            float:left;
            height:100vh;
            background:#f2f2f2;
            padding:20px;
        }
        .content{
            margin-left:220px;
            padding:20px;
        }
        a{display:block;margin:10px 0}
    </style>
</head>

<body>

<div class="sidebar">
    <h3>User Menu</h3>

    <a href="/dashboard">Dashboard</a>
    <a href="/profile">Profile</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button>Logout</button>
    </form>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
