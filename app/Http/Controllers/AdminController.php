<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers'  => User::count(),
            'adminCount'  => User::admins()->count(),
            'latestUsers' => User::latest()->take(5)->get(),
        ]);
    }

    public function users(): View
    {
        return view('admin.users', [
            'users' => User::latest()->paginate(20),
        ]);
    }
}
