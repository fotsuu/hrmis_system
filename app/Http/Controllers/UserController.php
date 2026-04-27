<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'superadmin') {
            abort(403, 'Unauthorized access.');
        }

        $users = User::with('employee')->get();
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        if (Auth::user()->role !== 'superadmin') {
            abort(403, 'Unauthorized access.');
        }

        $request->validate(['role' => 'required|in:superadmin,admin,employee']);
        $user->update(['role' => $request->role]);

        return redirect()->back()->with('success', 'User role updated successfully.');
    }
}
