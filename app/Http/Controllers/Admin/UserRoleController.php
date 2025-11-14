<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'super-admin')->get();
        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya super admin yang bisa ubah role.');
        }

        $request->validate(['role' => 'in:user,admin']);

        $user->update(['role' => $request->role]);

        return back()->with('success', 'Role pengguna diperbarui.');
    }
}

