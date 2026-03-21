<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $settings = Setting::where('role_id', $user->role_id)->first();

        return view('dashboard.index', compact('user', 'settings'));
    }
}
