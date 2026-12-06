<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'librarian'])],
            'is_active' => ['required', 'boolean'],
        ]);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'librarian'])],
            'is_active' => ['required', 'boolean'],
        ]);

        // Prevent an admin from deactivating their own account.
        if (
            $user->id === auth()->id() &&
            !$request->boolean('is_active')
        ) {
            return back()
                ->withInput()
                ->with('error', 'You cannot deactivate your own account.');
        }

        // Prevent an admin from removing their own admin role.
        if (
            $user->id === auth()->id() &&
            $validated['role'] !== 'admin'
        ) {
            return back()
                ->withInput()
                ->with('error', 'You cannot remove your own Admin role.');
        }

        // Keep the current password if no new password was entered.
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        if ($user->role === 'admin' && $user->is_active) {
            $activeAdminsCount = User::where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($activeAdminsCount <= 1) {
                return redirect()
                    ->route('admin.users.index')
                    ->with('error', 'Cannot delete the last active Admin account.');
            }
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
