<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Challenge;
use App\Models\ProgressEntry;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users'      => User::count(),
            'challenges' => Challenge::count(),
            'entries'    => ProgressEntry::count(),
            'admins'     => User::where('role', 'admin')->count(),
        ];

        $users      = User::withCount('challenges')->latest()->paginate(20);
        $challenges = Challenge::with('user')->latest()->paginate(20);

        return view('admin.index', compact('stats', 'users', 'challenges'));
    }
}