<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $roles = Role::orderBy('name')->get();
        $selectedRoleId = request()->integer('role_id') ?: $user->role_id;
        $setting = Setting::where('role_id', $selectedRoleId)->first();

        return view('settings.vendor', compact('setting', 'roles', 'selectedRoleId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'logo' => 'nullable|image|max:2048',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
        ]);

        $setting = Setting::firstOrNew(['role_id' => $validated['role_id']]);

        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $validated['logo'] = $request->file('logo')->store('vendor-logos', 'public');
        } else {
            unset($validated['logo']);
        }

        $setting->fill($validated);
        $setting->save();

        return back()->with('success', 'Settings saved successfully.');
    }
}
