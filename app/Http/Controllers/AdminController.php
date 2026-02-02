<?php

// namespace App\Http\Controllers;

// use App\Models\User;

// class AdminController extends Controller
// {
//     // dashboard
//    public function dashboard()
// {
//     $totalUsers = \App\Models\User::count();
//     $totalAdmins = \App\Models\User::where('role','admin')->count();

//     return view('admin.dashboard', compact('totalUsers','totalAdmins'));
// }


//     // danh sách user
//     public function users()
//     {
//         $users = User::all();
//         return view('admin.users', compact('users'));
//     }
// } -->

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    // ===== Dashboard =====
    public function dashboard()
    {
        $totalUsers  = User::count();
        $totalAdmins = User::where('role', 'admin')->count();

        return view('admin.dashboard', compact('totalUsers','totalAdmins'));
    }

    // ===== Manage Users =====
    public function users()
    {
        $users = User::all();

        return view('admin.users', compact('users'));
    }

    // ===== Total Accounts (FIX LỖI Ở ĐÂY) =====
    public function stats()
    {
        $totalUsers  = User::count();
        $totalAdmins = User::where('role','admin')->count();

        return view('admin.stats', compact('totalUsers','totalAdmins'));
    }
}
