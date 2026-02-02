<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

// class AuthenticatedSessionController extends Controller
// {
//     /**
//      * Display the login view.
//      */
//     public function create(): View
//     {
//         return view('auth.login');
//     }

//     /**
//      * Handle an incoming authentication request.
//      */
//     public function store(LoginRequest $request): RedirectResponse
//     {
//         $request->authenticate();

//         $request->session()->regenerate();

//         return redirect()->intended(route('dashboard', absolute: false));
//     }

//     /**
//      * Destroy an authenticated session.
//      */
//     public function destroy(Request $request): RedirectResponse
//     {
//         Auth::guard('web')->logout();

//         $request->session()->invalidate();

//         $request->session()->regenerateToken();

//         return redirect('/');
//     }
// // }
// class AuthenticatedSessionController extends Controller
// {
//     /**
//      * Display the login view.
//      */
//     public function create(): View
//     {
//         return view('auth.login');
//     }

//     /**
//      * Handle an incoming authentication request.
//      */
//     public function store(Request $request): RedirectResponse
//     {
//         $key = Str::lower($request->email).'|'.$request->ip();

//         // 🚫 quá 5 lần
//         if (RateLimiter::tooManyAttempts($key, 5)) {
//             $seconds = RateLimiter::availableIn($key);

//             throw ValidationException::withMessages([
//                 'email' => "Bạn nhập sai quá nhiều lần. Thử lại sau {$seconds} giây.",
//             ]);
//         }

//         // 🔐 login
//         if (!Auth::attempt($request->only('email', 'password'))) {

//             RateLimiter::hit($key, 60);

//             throw ValidationException::withMessages([
//                 'email' => 'Sai email hoặc mật khẩu.',
//             ]);
//         }

//         // ✅ thành công
//         RateLimiter::clear($key);

//         $request->session()->regenerate();

//         return redirect()->intended(route('dashboard'));
//     }

//     /**
//      * Destroy an authenticated session.
//      */
//     public function destroy(Request $request): RedirectResponse
//     {
//         Auth::guard('web')->logout();

//         $request->session()->invalidate();

//         $request->session()->regenerateToken();

//         return redirect('/');
//     }
// } -->

class AuthenticatedSessionController extends Controller
{
    /**
     * Hiển thị trang login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Xử lý login + rate limit
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $key = Str::lower($request->email).'|'.$request->ip();

        /*
        |--------------------------------------------------------------------------
        | 🚫 Nếu vượt quá 5 lần → khóa
        |--------------------------------------------------------------------------
        */
        if (RateLimiter::tooManyAttempts($key, 5)) {

            $seconds = RateLimiter::availableIn($key);

            return back()
                ->withErrors([
                    'email' => 'Bạn nhập sai quá nhiều lần.'
                ])
                ->with('seconds', $seconds); // 👈 gửi seconds sang view
        }

        /*
        |--------------------------------------------------------------------------
        | 🔐 Thử đăng nhập
        |--------------------------------------------------------------------------
        */
        if (!Auth::attempt($request->only('email', 'password'))) {

            RateLimiter::hit($key, 60); // khóa 60s

            return back()->withErrors([
                'email' => 'Sai email hoặc mật khẩu.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ✅ Thành công → reset
        |--------------------------------------------------------------------------
        */
        RateLimiter::clear($key);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
