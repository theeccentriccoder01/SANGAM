<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboarded
{
    /**
     * Handle an incoming request.
     *
     * Redirect users who haven't completed onboarding to the onboarding flow,
     * except when they are already visiting onboarding routes or logging out.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Allow access to onboarding routes and logout while not completed
        $isOnboardingRoute = $request->is('onboarding')
            || $request->is('onboarding/*');
        $isLogout = $request->is('logout');

        if (! $user->onboarding_completed && ! $isOnboardingRoute && ! $isLogout) {
            return redirect()->route('onboarding.show');
        }

        return $next($request);
    }
}
