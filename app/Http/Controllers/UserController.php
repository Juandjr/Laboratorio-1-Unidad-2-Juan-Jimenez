<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }

        $users = User::with('role')->get();
        $roles = Role::orderBy('id')->get();
        return view('user.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request, User $user)
    {
        $admin = auth()->user();
        if (!$admin || !$admin->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->role_id = $request->role_id;
        $user->save();

        return redirect()->route('users.index')->with('success', 'Rol actualizado correctamente.');
    }
}
