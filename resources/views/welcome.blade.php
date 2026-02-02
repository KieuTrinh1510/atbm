<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel Security') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-slate-900 text-white min-h-screen flex flex-col items-center justify-center relative overflow-hidden">

    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&q=80&w=2070" 
             class="w-full h-full object-cover opacity-20" alt="Security Background">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/50 to-slate-950"></div>
    </div>

    <header class="absolute top-0 w-full p-6 z-20 flex justify-center">
        <nav class="flex items-center justify-between w-full max-w-4xl">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse shadow-[0_0_8px_#3b82f6]"></div>
                <span class="text-xs font-bold tracking-widest text-slate-400 uppercase">Kieu Trinh xinh hái</span>
            </div>

            @if (Route::has('login'))
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-slate-300 hover:text-blue-400 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-blue-400 transition">Đăng nhập</a>
                        
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" 
                            class="px-5 py-2 rounded-full border border-blue-500/30 bg-blue-500/10 text-xs font-bold text-blue-400 uppercase tracking-tight hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-300 shadow-[0_0_15px_rgba(59,130,246,0.1)]">
                                Đăng ký
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </nav>
    </header>

    <main class="relative z-10 w-full max-w-md px-6">
        <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-3xl shadow-2xl">
            <div class="mb-8 flex justify-center">
                <div class="p-4 bg-blue-600/20 rounded-2xl border border-blue-500/30">
                    <svg class="w-10 h-10 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                    </svg>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-center mb-2">Hệ thống Bảo mật</h1>
            <p class="text-slate-400 text-center text-sm mb-8">Dữ liệu của bạn được mã hóa đầu cuối theo tiêu chuẩn AES-256.</p>

            <div class="space-y-4">
                <a href="{{ route('login') }}" class="block w-full text-center bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3 rounded-xl transition duration-300 shadow-lg shadow-blue-600/20">
                    Bắt đầu phiên làm việc
                </a>
                
                <div class="flex items-center justify-center gap-2 text-xs text-slate-500 mt-6">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                    Kết nối an toàn (SSL)
                </div>
            </div>
        </div>

        <footer class="mt-8 text-center text-xs text-slate-500">
        
        </footer>
    </main>

</body>
</html>