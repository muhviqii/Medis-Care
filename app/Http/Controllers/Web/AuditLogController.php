<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('audit-logs.view');

        $filters = $request->validate([
            'module' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $logs = AuditLog::query()
            ->with('user:id,name,email')
            ->when($request->filled('module'), fn ($query) => $query->where('module', $filters['module']))
            ->when($request->filled('action'), fn ($query) => $query->where('action', 'like', '%'.$filters['action'].'%'))
            ->when($request->filled('user_id'), fn ($query) => $query->where('user_id', $filters['user_id']))
            ->when($request->filled('start_date'), fn ($query) => $query->whereDate('created_at', '>=', $filters['start_date']))
            ->when($request->filled('end_date'), fn ($query) => $query->whereDate('created_at', '<=', $filters['end_date']))
            ->latest('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('audit-logs.index', [
            'logs' => $logs,
            'modules' => AuditLog::query()->distinct()->orderBy('module')->pluck('module'),
            'users' => \App\Models\User::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }
}
