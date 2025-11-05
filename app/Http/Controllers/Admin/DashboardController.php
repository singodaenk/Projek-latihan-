<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $recentUsers = User::latest()->take(5)->get();
        
        // Jika ada model Activity, ganti dengan:
        // $totalActivities = \App\Models\Activity::count();
        $totalActivities = 58; // Temporary value

        return view('admin.index', compact('totalUsers', 'recentUsers', 'totalActivities'));
    }
}