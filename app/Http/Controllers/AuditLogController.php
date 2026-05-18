<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')
            ->filterByAction($request->input('action'))
            ->filterByEntityType($request->input('entity_type'))
            ->filterByUser($request->input('user_id'))
            ->filterByDateRange($request->input('date_from'), $request->input('date_to'));

        $logs = $query->orderByDesc('created_at')->paginate(50);
        $users = User::orderBy('name')->get();

        $actions = ['create', 'update', 'delete', 'assign', 'unassign', 'export', 'import'];
        $entityTypes = ['employee', 'hardware', 'printer', 'cartridge', 'user', 'office'];

        return view('admin.audit-log.index', compact('logs', 'users', 'actions', 'entityTypes'));
    }
}
