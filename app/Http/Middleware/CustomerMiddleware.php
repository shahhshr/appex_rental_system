<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Please login to access this page.');
        }

        // Check if user has customer role
        if (auth()->user()->role !== 'customer') {
            // Redirect based on user role
            switch (auth()->user()->role) {
                case 'admin':
                    return redirect('/admin/dashboard')->with('error', 'Access denied. Admin area only.');
                case 'owner':
                    return redirect('/owner/dashboard')->with('error', 'Access denied. Owner area only.');
                default:
                    return redirect('/home')->with('error', 'Unauthorized access.');
            }
        }

        return $next($request);
    }
}
