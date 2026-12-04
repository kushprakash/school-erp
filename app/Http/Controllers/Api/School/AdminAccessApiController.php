<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class AdminAccessApiController extends Controller
{
    protected function ensureAuth()
    {
        if (!session()->has('school_user_logged_in')) {
            abort(response()->json(['message' => 'Unauthorized'], 401));
        }
    }

    // ─── Branches ───────────────────────────────────────────────
    public function branches()
    {
        $this->ensureAuth();
        return response()->json(['items' => Branch::latest('id')->get()]);
    }

    public function storeBranch(Request $request)
    {
        $this->ensureAuth();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:tenant.branches,code',
            'address' => 'nullable|string',
            'mobile' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'status' => 'nullable|in:active,inactive',
        ]);
        $data['status'] = $data['status'] ?? 'active';
        $branch = Branch::create($data);
        AuditLogController::log('branch', 'create', 'Created branch: ' . $branch->name);
        return response()->json(['message' => 'Branch created successfully.', 'item' => $branch], 201);
    }

    public function updateBranch(Request $request, int $id)
    {
        $this->ensureAuth();
        $branch = Branch::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:tenant.branches,code,' . $id,
            'address' => 'nullable|string',
            'mobile' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'status' => 'nullable|in:active,inactive',
        ]);
        $branch->update($data);
        AuditLogController::log('branch', 'update', 'Updated branch: ' . $branch->name);
        return response()->json(['message' => 'Branch updated successfully.', 'item' => $branch]);
    }

    public function destroyBranch(int $id)
    {
        $this->ensureAuth();
        $branch = Branch::findOrFail($id);
        $branch->delete();
        AuditLogController::log('branch', 'delete', 'Deleted branch ID: ' . $id);
        return response()->json(['message' => 'Branch deleted successfully.']);
    }

    // ─── Academic Sessions ──────────────────────────────────────
    public function academicSessions()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => AcademicSession::with('branch')->latest('id')->get(),
            'branches' => Branch::where('status', 'active')->get(['id', 'name']),
        ]);
    }

    public function storeAcademicSession(Request $request)
    {
        $this->ensureAuth();
        $data = $request->validate([
            'session_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'branch_id' => 'nullable|integer',
            'is_current' => 'boolean',
        ]);

        if (!empty($data['is_current'])) {
            AcademicSession::where('is_current', true)->update(['is_current' => false]);
        }

        $item = AcademicSession::create([
            'session_name' => $data['session_name'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'branch_id' => $data['branch_id'] ?? null,
            'is_current' => (bool) ($data['is_current'] ?? false),
            'status' => 'active',
            'created_by' => session('school_user_id'),
        ]);

        return response()->json(['message' => 'Academic Session created successfully.', 'item' => $item->load('branch')], 201);
    }

    public function updateAcademicSession(Request $request, int $id)
    {
        $this->ensureAuth();
        $session = AcademicSession::findOrFail($id);
        $data = $request->validate([
            'session_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'branch_id' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
            'is_current' => 'boolean',
        ]);

        if (!empty($data['is_current']) && !$session->is_current) {
            AcademicSession::where('is_current', true)->update(['is_current' => false]);
        }

        $session->update([
            'session_name' => $data['session_name'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'branch_id' => $data['branch_id'] ?? null,
            'is_current' => (bool) ($data['is_current'] ?? false),
            'status' => $data['status'],
            'updated_by' => session('school_user_id'),
        ]);

        return response()->json(['message' => 'Academic Session updated successfully.', 'item' => $session->load('branch')]);
    }

    public function destroyAcademicSession(int $id)
    {
        $this->ensureAuth();
        $session = AcademicSession::findOrFail($id);
        if ($session->is_current) {
            return response()->json(['message' => 'Cannot delete the current active academic session.'], 422);
        }
        $session->delete();
        return response()->json(['message' => 'Academic Session deleted successfully.']);
    }

    // ─── Audit Logs ─────────────────────────────────────────────
    public function auditLogs(Request $request)
    {
        $this->ensureAuth();
        $q = AuditLog::with('user')->orderBy('created_at', 'desc');
        if ($search = trim((string) $request->query('q', ''))) {
            $q->where(function ($sub) use ($search) {
                $sub->where('module', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }
        return response()->json(['items' => $q->take(200)->get()]);
    }

    // ─── Roles & Permissions ────────────────────────────────────
    protected function seedDefaultPermissions(): void
    {
        $defaultModules = [
            'Dashboard', 'Branches', 'Academic Sessions', 'Roles', 'Users', 'Students',
            'Teachers', 'Attendance', 'Fees', 'Exams', 'Homeworks', 'Videos',
            'Live Classes', 'Question Desk', 'Online Tests', 'Message Center',
            'Notices', 'Settings', 'Expenses', 'Inventory', 'Transport', 'Hostel',
            'Library', 'Certificates', 'ID Cards', 'HR', 'Front Office', 'Portal Credentials',
        ];
        $existingGroups = Permission::distinct()->pluck('group_name')->filter()->all();
        $modules = array_values(array_unique(array_merge($existingGroups, $defaultModules)));
        $actions = ['view', 'add', 'edit', 'delete'];

        foreach ($modules as $module) {
            $slug = strtolower(str_replace(' ', '_', trim($module)));
            foreach ($actions as $action) {
                Permission::firstOrCreate(
                    ['name' => "{$slug}.{$action}"],
                    ['group_name' => $module]
                );
            }
        }
    }

    public function roles()
    {
        $this->ensureAuth();
        $this->seedDefaultPermissions();
        return response()->json([
            'roles' => Role::with('permissions')->get(),
            'permissions' => Permission::all()->groupBy('group_name'),
        ]);
    }

    public function storeRole(Request $request)
    {
        $this->ensureAuth();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'permissions' => 'nullable|array',
        ]);
        $role = Role::create(['name' => $data['name'], 'status' => 'active']);
        if (!empty($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }
        return response()->json(['message' => 'Role created successfully.', 'item' => $role->load('permissions')], 201);
    }

    public function updateRole(Request $request, int $id)
    {
        $this->ensureAuth();
        $role = Role::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'permissions' => 'nullable|array',
        ]);
        $role->update(['name' => $data['name']]);
        $role->permissions()->sync($data['permissions'] ?? []);
        return response()->json(['message' => 'Role updated successfully.', 'item' => $role->load('permissions')]);
    }

    public function destroyRole(int $id)
    {
        $this->ensureAuth();
        $role = Role::findOrFail($id);
        if (in_array(strtolower($role->name), ['admin', 'super admin'])) {
            return response()->json(['message' => 'Cannot delete system default roles.'], 422);
        }
        $role->delete();
        return response()->json(['message' => 'Role deleted successfully.']);
    }

    public function rolePermissions(Request $request)
    {
        $this->ensureAuth();
        $this->seedDefaultPermissions();
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all()->groupBy('group_name');
        $selectedRole = $request->query('role_id')
            ? $roles->firstWhere('id', (int) $request->query('role_id'))
            : $roles->first();

        return response()->json([
            'roles' => $roles,
            'permissions' => $permissions,
            'selectedRole' => $selectedRole,
        ]);
    }

    public function updateRolePermissions(Request $request)
    {
        $this->ensureAuth();
        $data = $request->validate([
            'role_id' => 'required|integer',
            'permissions' => 'nullable|array',
        ]);
        $role = Role::findOrFail($data['role_id']);
        $role->permissions()->sync($data['permissions'] ?? []);
        return response()->json(['message' => 'Permissions updated successfully.', 'role' => $role->load('permissions')]);
    }

    // ─── Users & User Role Mapping ──────────────────────────────
    public function users()
    {
        $this->ensureAuth();
        $this->seedDefaultPermissions();
        return response()->json([
            'items' => User::with('role.permissions', 'branch', 'permissions')->latest('id')->get(),
            'roles' => Role::with('permissions')->get(['id', 'name']),
            'permissions' => Permission::all()->groupBy('group_name'),
            'branches' => Branch::where('status', 'active')->get(['id', 'name']),
        ]);
    }

    public function storeUser(Request $request)
    {
        $this->ensureAuth();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenant.users,email',
            'mobile' => 'nullable|string|max:30',
            'password' => 'required|string|min:4',
            'role_id' => 'required|integer',
            'branch_id' => 'nullable|integer',
            'status' => 'nullable|in:active,inactive',
        ]);
        $data['password'] = bcrypt($data['password']);
        $data['status'] = $data['status'] ?? 'active';
        $data['branch_id'] = $data['branch_id'] ?? session('school_user_branch_id');
        $user = User::create($data);
        return response()->json(['message' => 'User created successfully.', 'item' => $user->load('role', 'branch')], 201);
    }

    public function updateUser(Request $request, int $id)
    {
        $this->ensureAuth();
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenant.users,email,' . $id,
            'mobile' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:4',
            'role_id' => 'required|integer',
            'branch_id' => 'nullable|integer',
            'status' => 'nullable|in:active,inactive',
        ]);
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        return response()->json(['message' => 'User updated successfully.', 'item' => $user->load('role', 'branch')]);
    }

    public function destroyUser(int $id)
    {
        $this->ensureAuth();
        if ((int) session('school_user_id') === $id) {
            return response()->json(['message' => 'Cannot delete currently logged-in user.'], 422);
        }
        User::findOrFail($id)->delete();
        return response()->json(['message' => 'User deleted successfully.']);
    }

    public function updateUserRole(Request $request)
    {
        $this->ensureAuth();
        $data = $request->validate([
            'user_id' => 'required|integer',
            'role_id' => 'required|integer',
        ]);
        $user = User::findOrFail($data['user_id']);
        $user->update(['role_id' => $data['role_id']]);
        return response()->json(['message' => 'User Role updated successfully.', 'item' => $user->load('role.permissions', 'branch', 'permissions')]);
    }

    public function updateUserPermissions(Request $request)
    {
        $this->ensureAuth();
        $data = $request->validate([
            'user_id' => 'required|integer',
            'permissions' => 'nullable|array',
        ]);
        $user = User::findOrFail($data['user_id']);
        $user->permissions()->sync($data['permissions'] ?? []);
        return response()->json([
            'message' => 'User extra permissions updated successfully.',
            'item' => $user->load('role.permissions', 'branch', 'permissions'),
        ]);
    }
}

