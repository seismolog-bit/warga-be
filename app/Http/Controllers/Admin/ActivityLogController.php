<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(20);
        
        return view('pages.admin.logs.index', [
            'title' => 'Audit Trail / Activity Logs',
            'logs' => $logs
        ]);
    }
}
