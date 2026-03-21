<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSession
{
    public function handle(Request $request, Closure $next)
    {
        // Pages that anyone can see without login
        $except = [
            'login',
            'login/post',
            'captcha',
            'clear-cache',
        ];

        if (Auth::check()) {
            return $next($request);
        }

        if (in_array($request->path(), $except)) {
            return $next($request);
        }

        return redirect('/login');

    }
}
