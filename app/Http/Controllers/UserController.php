<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ✅ NO constructor here (IMPORTANT)

    // ✅ 1. LIST USERS
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    // ✅ 2. CREATE FORM
    public function create()
    {
        return view('users.create');
    }

    // ✅ 3. STORE USER
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role'     => 'required|in:admin,staff',
        ]);

        $validated['role'] = strtolower($validated['role']);
        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User added successfully!');
    }

    // ✅ DELETE USER
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'You cannot delete the last admin.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully!');
    }

    // ✅ EDIT USER
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // ✅ UPDATE USER
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role'     => 'required|in:admin,staff',
            'password' => 'nullable|string|min:8',
        ]);

        $validated['role'] = strtolower($validated['role']);

        // Prevent self role change
        if (auth()->id() === $user->id) {
            $validated['role'] = $user->role;
        }

        // Prevent removing last admin
        if ($user->role === 'admin' && $validated['role'] !== 'admin') {
            if (User::where('role', 'admin')->count() <= 1) {
                return back()->with('error', 'At least one admin must remain.');
            }
        }

        // Update password if provided
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully!');
    }
}