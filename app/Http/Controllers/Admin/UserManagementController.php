<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,user',
            'status' => 'required|in:active,inactive',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        AuditLogService::log($admin->id, 'ADMIN_CREATE_USER', 'USER_MGMT', "Admin membuat akun baru: {$user->email} ({$user->role}).");

        return back()->with('success', "Akun {$user->name} ({$user->email}) berhasil dibuat!");
    }

    public function toggleStatus(User $user)
    {
        $admin = Auth::user();

        // Cannot deactivate developer
        if ($user->isDeveloper()) {
            return back()->with('error', 'Akun Developer tidak dapat dinonaktifkan.');
        }

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        AuditLogService::log($admin->id, 'TOGGLE_USER_STATUS', 'USER_MGMT', "Admin mengubah status akun {$user->email} menjadi {$user->status}.");

        return back()->with('success', "Status akun {$user->name} berhasil diubah menjadi {$user->status}.");
    }

    public function updateRole(Request $request, User $user)
    {
        $admin = Auth::user();

        if ($user->isDeveloper()) {
            return back()->with('error', 'Role Developer tidak dapat diubah dari panel Admin.');
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->role = $validated['role'];
        $user->save();

        AuditLogService::log($admin->id, 'UPDATE_USER_ROLE', 'USER_MGMT', "Admin mengubah role akun {$user->email} menjadi {$user->role}.");

        return back()->with('success', "Role akun {$user->name} berhasil diperbarui.");
    }
}
