<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $previousGuard = Auth::getDefaultDriver();
        Auth::shouldUse('admin');

        try {
            $user = Auth::guard('admin')->user();

            if ($user === null) {
                return redirect()->guest(route('admin.login'));
            }

            if (! $user->isAdmin()) {
                Auth::guard('admin')->logout();

                abort(403, 'Administrator access required.');
            }

            return $next($request);
        } finally {
            Auth::shouldUse($previousGuard);
        }
    }
}
