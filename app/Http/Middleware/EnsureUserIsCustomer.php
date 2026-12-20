<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('web');

        if ($user === null) {
            return redirect()->guest(route('login'));
        }

        if ($user->role !== UserRole::Customer) {
            abort(403, 'Customer access required.');
        }

        return $next($request);
    }
}
