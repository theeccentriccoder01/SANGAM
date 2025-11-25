<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class NonAdminMiddleware
{
    /**
     * Prevent admin users from accessing non-admin (social) routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->is_admin) {
            // If admin hits social dashboard or other non-admin pages guarded by this middleware,
            // redirect them to the admin dashboard.
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
