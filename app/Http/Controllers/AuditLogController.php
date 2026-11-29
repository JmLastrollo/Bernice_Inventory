<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')->latest();

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        $logs    = $query->paginate(25)->withQueryString();
        $modules = AuditLog::select('module')->distinct()->orderBy('module')->pluck('module');
        $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $total   = AuditLog::count();

        return view('audit-logs.index', compact('logs', 'modules', 'actions', 'total'));
    }

    public function clear(Request $request)
    {
        $before = $request->input('before_days', 90);
        $count  = AuditLog::where('created_at', '<', now()->subDays((int) $before))->count();
        AuditLog::where('created_at', '<', now()->subDays((int) $before))->delete();

        \App\Models\AuditLog::record('Audit Logs', 'clear', "Cleared {$count} audit log entries older than {$before} days.");

        return back()->with('success', "Cleared {$count} log entries older than {$before} days.");
    }
}
