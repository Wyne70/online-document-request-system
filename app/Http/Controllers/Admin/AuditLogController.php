<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * List audit logs with optional action filter.
     */
    public function index(\Illuminate\Http\Request $request): View
    {
        $action = $request->query('action');

        $logs = AuditLog::with('user')
            ->when($action, fn ($query) => $query->where('action', $action))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('admin.audit-logs.index', compact('logs', 'actions', 'action'));
    }
}
