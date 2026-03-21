<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $usersQuery = User::with('role')->latest();

        if ($search !== '') {
            $usersQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $users = $usersQuery->get();

        return view('users.index', compact('users', 'search'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('users.create', compact('roles'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'about' => 'required|string',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'about' => $validated['about'],
            'role_id' => $validated['role_id'],
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'about' => 'required|string',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'about' => $validated['about'],
            'role_id' => $validated['role_id'],
        ]);

        if (!empty($validated['password'])) {
           $user->password = $validated['password']; // plain text
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    public function bulk(Request $request)
    {
        $data = $request->validate([
            'bulk_action' => 'required|string',
            'ids' => 'array',
            'ids.*' => 'integer|exists:users,id',
        ]);

        $action = $data['bulk_action'] ?? '';
        if ($action === 'delete' && !empty($data['ids'])) {
            User::whereIn('id', $data['ids'])->delete();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Selected users deleted successfully.']);
            }

            return back()->with('success', 'Selected users deleted successfully.');
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Please select users and a valid bulk action.'], 422);
        }

        return back()->with('error', 'Please select users and a valid bulk action.');
    }

    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $exists = User::where('email', $request->string('email')->toString())->exists();

        return response()->json([
            'exists' => $exists,
        ]);
    }
}
