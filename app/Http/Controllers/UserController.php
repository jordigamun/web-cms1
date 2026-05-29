<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index()
    {
        Gate::authorize('manage-users');
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        Gate::authorize('manage-users');
        return view('users.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('manage-users');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,normal,basic',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('users.index')->with('success', 'Usuari creat correctament.');
    }

    public function edit(User $user)
    {
        Gate::authorize('manage-users');
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('manage-users');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,normal,basic',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuari actualitzat correctament.');
    }

    public function destroy(User $user)
    {
        Gate::authorize('manage-users');
        
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'No pots eliminar el teu propi usuari.');
        }
        
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuari eliminat correctament.');
    }
}
