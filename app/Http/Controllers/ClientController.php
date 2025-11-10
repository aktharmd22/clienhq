<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    /**
     * Show the client creation form.
     */
     public function index()
    {
        $user = Auth::user();
    
        // Only agency owners and freelancers can see their clients
        if (!$user->isAgencyOwner() && !$user->isFreelancer()) {
            abort(403, 'Unauthorized access.');
        }
    
        // Fetch clients created by this user
        $clients = $user->clients()->latest()->get();
    
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $user = Auth::user();

        // Allow only Agency Owners or Freelancers
        if (!$user->isAgencyOwner() && !$user->isFreelancer()) {
            abort(403, 'Only Agency Owners or Freelancers can add clients.');
        }

        return view('clients.create');
    }

    /**
     * Handle client creation.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->isAgencyOwner() && !$user->isFreelancer()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $client = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_CLIENT,
            'created_by' => $user->id,
        ]);

        return redirect('/clients')->with('success', 'Client added successfully!');
    }
}
