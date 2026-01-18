<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Make sure the user is logged in first
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        // Check if the user is admin
        // Use is_admin boolean or role column
        $user = auth()->user();
        if (($user->is_admin ?? false) !== true && ($user->role ?? '') !== 'admin') {
            abort(403, 'Forbidden: Admins only');
        }

        return $next($request);
    }
}
