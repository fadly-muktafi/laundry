<?php

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

if (!function_exists('logActivity')) {
    function logActivity($activity)
    {
        $user = Auth::user();

        ActivityLog::create([
            'user_id'   => $user?->id,
            'activity'  => $activity,
            'ip_address'=> request()->ip(),
            'user_agent'=> request()->header('User-Agent'),
        ]);
    }
}
