<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $action = trim((string) $request->query('action'));
        $module = trim((string) $request->query('module'));
        $userId = trim((string) $request->query('user_id'));
        $date = trim((string) $request->query('date'));

        $logs = ActivityLog::with('user')
            ->when(in_array(strtoupper($action), ['CREATE', 'UPDATE', 'DELETE'], true), function ($query) use ($action) {
                $query->where('action', strtoupper($action));
            })
            ->when($module !== '', function ($query) use ($module) {
                $query->where('module', $module);
            })
            ->when($userId !== '', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->when($date !== '', function ($query) use ($date) {
                $query->whereDate('created_at', $date);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $users = User::orderBy('name')->get();
        $modules = ['Course', 'Participant', 'Enrollment'];

        return view('admin.activity-logs.index', compact(
            'logs',
            'users',
            'modules',
            'action',
            'module',
            'userId',
            'date'
        ));
    }
}