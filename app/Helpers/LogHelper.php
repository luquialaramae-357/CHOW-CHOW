<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class LogHelper
{
    public static function add($action, $description = null)
    {
        $ip = Request::ip();

        // Detect who is logged in (admin or customer)
        $admin = Auth::guard('admin')->user();
        $customer = Auth::guard('customer')->user();
        $user = $admin ?? $customer;

        // Determine user type and ID based on guard
        if ($admin) {
            $userType = 'admin';
            $userId = $admin->id;
            $username = $admin->username ?? 'Admin';
        } elseif ($customer) {
            $userType = 'customer';
            $userId = $customer->u_id ?? $customer->id ?? null;
            $username = $customer->username ?? 'Customer';
        } else {
    
            $userType = 'system';
            $userId = null;
            $username = 'System';
        }

        // Create the log entry
        ActivityLog::create([
            'user_type' => $userType,
            'user_id' => $userId,
            'username' => $username,
            'ip_address' => $ip,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
