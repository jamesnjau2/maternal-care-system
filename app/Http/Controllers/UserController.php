<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name', 'asc')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,clinician,facility_manager',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        AuditLogger::log('created', 'User', $user->id, "Created user account: {$user->email} ({$user->role})");

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,clinician,facility_manager',
            'is_active' => 'boolean',
        ]);

        $user->update($validated);
        AuditLogger::log('updated', 'User', $user->id, "Updated user account: {$user->email}");
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }
}