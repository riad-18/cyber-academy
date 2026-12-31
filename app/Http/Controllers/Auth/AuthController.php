<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Hat;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }

        $request->session()->regenerate();

        $selectedTeam = $request->validated('team');
        if ($selectedTeam) {
            $hat = Hat::where('slug', $selectedTeam)->first();
            if ($hat) {
                $user = $request->user();
                if ($user && $user->preferred_hat_id !== $hat->id) {
                    $user->preferred_hat_id = $hat->id;
                    $user->save();
                }
                $request->session()->put('active_hat', $hat->slug);
            }
        } elseif ($request->user()?->preferredHat) {
            $request->session()->put('active_hat', $request->user()->preferredHat->slug);
        }

        $destination = $request->user()?->isAdmin()
            ? route('admin.dashboard')
            : route('academy.index');

        return redirect()->intended($destination);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $hat = Hat::where('slug', $data['team'])->first();

        $user = new User;
        // Explicitly assign role server-side to prevent privilege escalation.
        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'student',
            'preferred_hat_id' => $hat?->id,
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('active_hat', $data['team']);

        return redirect()->route('academy.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $wasAdmin = $request->user()?->isAdmin() || $request->input('redirect_to') === 'admin';

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasAdmin ? 'admin.login' : 'login');
    }
}
