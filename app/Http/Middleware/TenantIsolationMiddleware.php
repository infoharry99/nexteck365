<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TenantIsolationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Allow super admin to pass through, or operate in business admin context
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        if (!$user->isBusinessAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        if (!$user->business_id || !$user->business) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Your account is not linked to any registered business.']);
        }

        if ($user->business->status === 'suspended') {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Your business account is suspended. Please contact the platform Super Admin.']);
        }

        if ($user->business->status === 'inactive') {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Your business account is inactive. Please contact support.']);
        }

        // Check if first-time login and profile completion is required
        if (!$user->first_login_completed && !$request->routeIs('business.profile*') && !$request->routeIs('logout')) {
            return redirect()->route('business.profile.edit')->with('info', 'Welcome! Please complete your business profile to activate AI lead scoring and email automation.');
        }

        return $next($request);
    }
}
