<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        $captchaQuestion = $this->generateCaptcha();

        return view('auth.login', compact('captchaQuestion'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'captcha' => 'required|numeric',
        ]);

        if ((int) $request->input('captcha') !== (int) session('captcha_sum')) {
            return back()
                ->withErrors(['captcha' => 'Captcha answer is incorrect.'])
                ->with('error', 'Captcha answer is incorrect.')
                ->withInput();
        }

        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()
                ->withErrors(['email' => 'User not found.'])
                ->with('error', 'User not found.')
                ->withInput();
        }

        if ($credentials['password'] !== $user->password) {
    return back()
        ->withErrors(['email' => 'Password does not match.'])
        ->with('error', 'Password does not match.')
        ->withInput();
}

        Auth::login($user, false);
        $request->session()->regenerate();
        $request->session()->put('logged_in', true);
        $request->session()->save();
        return redirect()->intended('/dashboard');
    }

    public function captchaMath()
    {
        $captchaQuestion = $this->generateCaptcha();
        return response()->json([
            'question' => $captchaQuestion,
        ]);
    }

    private function generateCaptcha(): string
    {
        $ops = ['+', '-', '*', '/'];
        $op = $ops[array_rand($ops)];
        $a = random_int(1, 9);
        $b = random_int(1, 9);

        if ($op === '-') {
            if ($b > $a) {
                [$a, $b] = [$b, $a];
            }
        }

        if ($op === '/') {
            $b = random_int(1, 9);
            $k = random_int(1, 9);
            $a = $b * $k;
        }

        $answer = match ($op) {
            '+' => $a + $b,
            '-' => $a - $b,
            '*' => $a * $b,
            '/' => intdiv($a, $b),
        };

        session(['captcha_sum' => $answer]);

        return "{$a} {$op} {$b}";
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
