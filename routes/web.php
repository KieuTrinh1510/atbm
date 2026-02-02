<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// use Illuminate\Support\Facades\Auth;

// Route::get('/', function () {

//     if (!Auth::check()) {
//         return redirect()->route('login');
//     }

//     if (Auth::user()->role === 'admin') {
//         return redirect()->route('admin.dashboard');
//     }

//     return redirect()->route('dashboard');
// });
// //
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
// routes test admin
Route::get('/admin', function () {
    return "Trang Admin - Chỉ admin mới thấy";
})->middleware(['auth', 'admin']);
// route admin
use App\Http\Controllers\AdminController;

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/users', [AdminController::class, 'users']);
});
// use App\Http\Controllers\UserController;

// Route::middleware(['auth','admin'])->prefix('admin')->group(function(){

//     Route::get('/dashboard', function () {
//         return view('admin.dashboard');
//     })->name('admin.dashboard');

//     Route::get('/users', [UserController::class,'index'])
//         ->name('admin.users');

// });
// Route::get('/dashboard', function () {

//     $totalUsers = \App\Models\User::count();
//     $totalAdmins = \App\Models\User::where('role','admin')->count();

//     return view('admin.dashboard', compact('totalUsers','totalAdmins'));

// })->name('admin.dashboard');
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/users', [AdminController::class, 'users'])
        ->name('admin.users');
});

// Route::prefix('admin')->middleware(['auth','admin'])->group(function () {

//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

//     Route::get('/users', [AdminController::class, 'users'])->name('admin.users');

//     Route::get('/stats', [AdminController::class, 'stats'])->name('admin.stats'); // Total Accounts

// });
Route::middleware(['auth','admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class,'dashboard'])->name('admin.dashboard');

    Route::get('/users', [AdminController::class,'users'])->name('admin.users');

    Route::get('/stats', [AdminController::class,'stats'])->name('admin.stats');
});
