<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ActivityLogsController extends Controller
{
    public function index()
    {
        $activityLogs = ActivityLog::all();

        return view('administrator.activity-logs.index', compact('activityLogs'));
    }
}
