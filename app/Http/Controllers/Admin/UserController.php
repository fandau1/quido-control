<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use App\Enums\Role;

class UserController
{
    public function index()
    {
        $users = User::query()
            ->withCount('tokens')
            ->get();

        $users->each(function (User $user) {
            $latestTokenUsedAt = $user->tokens()->max('last_used_at');
            $user->setAttribute(
                'latest_token_used_at',
                $latestTokenUsedAt ? Carbon::parse($latestTokenUsedAt) : null
            );
        });

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:4',
            'role' => 'required'
        ]);

        $data['password'] = Hash::make($data['password']);
        if ($data['role'] === 'admin') {
            $data['role'] = Role::ADMIN;
        } else {
            $data['role'] = Role::USER;
        }

        User::create($data);
        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'username' => 'required|unique:users,username,'.$user->id,
            'role' => 'required'
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($data['role'] === 'admin') {
            $data['role'] = Role::ADMIN;
        } else {
            $data['role'] = Role::USER;
        }

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
