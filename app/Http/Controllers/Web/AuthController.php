<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm(Request $request, string $guard = 'user')
    {
        $guard = $this->normalizeGuard($guard);

        return view("auth.login-admin", ['guard' => $guard]);
    }

    public function login(Request $request, string $guard = 'user')
    {
        $guard = $this->normalizeGuard($guard);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['role'] = $guard;

        if (Auth::guard($guard)->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended($guard === 'admin' ? route('admin.dashboard') : route('dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => __('The provided credentials do not match our records.'),
        ]);
    }

    public function logout(Request $request, string $guard = 'user')
    {
        $guard = $this->normalizeGuard($guard);

        Auth::guard($guard)->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($guard === 'admin' ? 'login.admin' : 'login');
    }

    private function normalizeGuard(string $guard): string
    {
        return $guard === 'admin' ? 'admin' : 'user';
    }
}
