<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->search) {
            $query->where('action', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('model', 'like', '%' . $request->search . '%');
        }

        if ($request->action) {
            $query->where('action', $request->action);
        }

        $logs    = $query->latest()->paginate(20)->withQueryString();
        $actions = AuditLog::distinct()->pluck('action');

        return view('audit.index', compact('logs', 'actions'));
    }
}