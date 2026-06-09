<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    public function index()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        // Fetch logs with the user who performed the action
        $logs = AuditLog::with('user')->orderBy('created_at', 'desc')->paginate(50);

        return view('school.audit_logs.index', compact('logs'));
    }

    /**
     * Static helper to log actions easily from any controller
     */
    public static function log($module, $action, $description = null)
    {
        if (!session()->has('school_user_id')) {
            return;
        }

        try {
            AuditLog::create([
                'user_id' => session('school_user_id'),
                'module' => $module,
                'action' => $action,
                'description' => $description,
                'ip_address' => request()->ip()
            ]);
        } catch (\Exception $e) {
            // Silently fail if log cannot be created to prevent interrupting main workflow
        }
    }
}
