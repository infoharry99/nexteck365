<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUser(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your user account has been deactivated.']);
            }

            if ($user->hasBusinessAccess() || $user->isTelecaller()) {
                if ($user->business && $user->business->status === 'suspended') {
                    Auth::logout();
                    return back()->withErrors(['email' => 'Your business account is suspended.']);
                }
                if ($user->business && $user->business->status === 'inactive') {
                    Auth::logout();
                    return back()->withErrors(['email' => 'Your business account is inactive.']);
                }
            }

            ActivityLog::log('User logged in', get_class($user), $user->id);

            return $this->redirectUser($user);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::log('User logged out', get_class(Auth::user()), Auth::id());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been successfully logged out.');
    }

    protected function redirectUser($user)
    {
        if ($user->isSuperAdmin()) {
            return redirect()->intended(route('superadmin.dashboard'));
        }

        if ($user->isTelecaller()) {
            return redirect()->intended(route('telecaller.dashboard'));
        }

        if ($user->isBusinessViewer()) {
            return redirect()->intended(route('business.dashboard'));
        }

        if (!$user->first_login_completed) {
            return redirect()->route('business.profile.edit')->with('info', 'Please complete your business profile to get started.');
        }

        return redirect()->intended(route('business.dashboard'));
    }
}
