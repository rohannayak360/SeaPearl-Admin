<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $rolesQuery = Role::withCount('users')->latest();

        if ($search !== '') {
            $rolesQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $roles = $rolesQuery->get();

        return view('users.roles.roles', compact('roles', 'search'));
    }

    public function create()
    {
        return view('users.roles.create');
    }

    public function edit(Role $role)
    {
        return view('users.roles.edit', compact('role'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'description' => 'required|string',
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        $permissions = array_values(array_unique($validated['permissions'] ?? []));

        Role::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'permissions' => $permissions,
        ]);

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    public function bulk(Request $request)
    {
        $data = $request->validate([
            'bulk_action' => 'required|string',
            'ids' => 'array',
            'ids.*' => 'integer|exists:roles,id',
        ]);

        $action = $data['bulk_action'] ?? '';
        if ($action !== 'delete' || empty($data['ids'])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Please select roles and a valid bulk action.'], 422);
            }
            return back()->with('error', 'Please select roles and a valid bulk action.');
        }

        User::whereIn('role_id', $data['ids'])->delete();
        Role::whereIn('id', $data['ids'])->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Selected roles deleted successfully.']);
        }

        return back()->with('success', 'Selected roles deleted successfully.');
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'description' => 'required|string',
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        $permissions = array_values(array_unique($validated['permissions'] ?? []));

        $role->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'permissions' => $permissions,
        ]);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        User::where('role_id', $role->id)->delete();
        $role->delete();

        return back()->with('success', 'Role deleted successfully.');
    }
}
