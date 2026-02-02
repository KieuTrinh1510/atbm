<!DOCTYPE html>
<html>
<head>
    <title>403 - Forbidden</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-10 rounded-xl shadow-lg text-center w-96">

        <h1 class="text-5xl font-bold text-red-500 mb-4">403</h1>

        <p class="mb-6 text-gray-600">
            Bạn không có quyền truy cập trang này
        </p>

        <div class="space-x-3">
            <a href="/dashboard"
               class="bg-blue-500 text-white px-4 py-2 rounded">
                Trang chủ
            </a>

            <form action="{{ route('logout') }}" method="POST" style="display: inline;" onsubmit="setTimeout(() => window.location.href = '/login', 500);">
                @csrf
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Đăng nhập lại
                </button>
            </form>
        </div>

    </div>

</body>
</html>
