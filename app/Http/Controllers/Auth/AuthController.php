<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        return back()
            ->withInput($request->only('email'))
            ->with('status', 'Preview mode: connect authentication logic before signing in.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
            'team' => ['required', 'in:blue,white,red'],
        ]);

        return back()
            ->withInput($request->only('name', 'email', 'team'))
            ->with('status', 'Preview mode: connect user registration and database migrations to create accounts.');
    }

    public function logout(Request $request): RedirectResponse
    {
        if ($request->input('redirect_to') === 'admin') {
            return redirect()->route('admin.login');
        }

        return redirect()->route('login');
    }
}
