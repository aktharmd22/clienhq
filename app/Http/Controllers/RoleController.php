<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function showRoleForm()
    {
        $user = Auth::user();
        if ($user->role) {
            return redirect('/dashboard');
        }
        return view('auth.select-role', compact('user'));
    }

    public function saveRole(Request $request)
    {
        $request->validate([
            'role' => 'required|in:freelancer,agency_owner',
        ]);

        $user = Auth::user();
        $user->role = $request->role;
        $user->save();

        return redirect('/dashboard')->with('success', 'Role selected successfully!');
    }
}
