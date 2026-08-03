<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->with('adminRole')->get();
        return view('admin.admin-users.index', compact('admins'));
    }

    public function create()
    {
        $roles = AdminRole::all();
        return view('admin.admin-users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'admin_role_id' => 'required|exists:admin_roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'admin_role_id' => $request->admin_role_id,
        ]);

        return redirect()->route('admin.admin-users.index')->with('success', 'Admin user created.');
    }

    public function edit(User $adminUser)
    {
        $roles = AdminRole::all();
        return view('admin.admin-users.edit', compact('adminUser', 'roles'));
    }

    public function update(Request $request, User $adminUser)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'admin_role_id' => 'required|exists:admin_roles,id',
        ]);

        $adminUser->update([
            'name' => $request->name,
            'admin_role_id' => $request->admin_role_id,
        ]);

        return redirect()->route('admin.admin-users.index')->with('success', 'Admin user updated.');
    }

    public function destroy(User $adminUser)
    {
        if ($adminUser->id === auth()->id()) {
            return back()->with('error', 'You cannot remove yourself.');
        }

        $adminUser->delete();
        return back()->with('success', 'Admin user removed.');
    }
}
