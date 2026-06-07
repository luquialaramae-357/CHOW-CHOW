<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function adminLogs()
{
    $logs = ActivityLog::with('admin')->latest()->get();
    return view('admin.logs.admin', compact('logs'));
}


    // Show all customer (user) logs
    public function userLogs()
    {
        $logs = ActivityLog::where('user_type', 'customer')
            ->latest()
            ->get();

        return view('admin.logs.user', compact('logs'));
    }
}
