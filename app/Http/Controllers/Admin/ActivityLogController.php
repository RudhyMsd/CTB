<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('author');

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%'.$request->input('q').'%')
                    ->orWhere('ip_address', 'like', '%'.$request->input('q').'%');
            });
        }

        $logs = $query->latest()->paginate(15)->withQueryString();

        return view('admin.log-aktivitas', compact('logs'));
    }

    public function markRead(Request $request)
    {
        $request->user()->forceFill([
            'notifications_read_at' => now(),
        ])->save();

        return response()->json(['ok' => true]);
    }
}