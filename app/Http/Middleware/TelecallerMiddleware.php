<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TelecallerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user->isTelecaller()) {
            abort(403, 'Unauthorized access. Telecaller account required.');
        }

        if (!$user->isActive()) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Your telecaller account has been deactivated.']);
        }

        if (!$user->business_id || !$user->business) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Your account is not linked to any registered business.']);
        }

        if ($user->business->status === 'suspended') {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Your business account is suspended.']);
        }

        if ($user->business->status === 'inactive') {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Your business account is inactive.']);
        }

        return $next($request);
    }
}
