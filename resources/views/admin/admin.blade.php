<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow p-4 flex gap-6">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.users') }}">Manage Users</a>
        <a href="{{ route('admin.stats') }}">Total Accounts</a>
    </nav>

    <div class="p-6">
        {{ $slot }}
    </div>

</body>
</html>
