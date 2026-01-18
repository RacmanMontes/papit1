<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckVerification
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Always allow these routes
            $allowedRoutes = [
                'verification.*',
                'logout',
                'user.profile.info',
                'user.browse-jobs',
                'admin.*', // Admins can access admin panel
            ];
            
            foreach ($allowedRoutes as $route) {
                if ($request->routeIs($route)) {
                    return $next($request);
                }
            }
            
            // Allow admin users to access admin panel without verification
            if ($user->is_admin && $request->is('admin/*')) {
                return $next($request);
            }
            
            // Check if user is verified
            if (!$user->isVerified()) {
                // Don't redirect if it's a Livewire update request
                if ($request->is('livewire/update') || $request->is('livewire/*')) {
                    // Livewire will handle the error
                    return $next($request);
                }
                
                return redirect()->route('verification.required')
                    ->with('warning', 'Please complete verification to access this feature.');
            }
        }
        
        return $next($request);
    }
}