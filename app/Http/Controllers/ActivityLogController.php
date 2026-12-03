<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-users');

        $logs = ActivityLog::with('user')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('activity-logs.index', ['logs' => $logs]);
    }
}
