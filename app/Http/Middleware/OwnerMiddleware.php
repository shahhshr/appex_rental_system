<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OwnerMiddleware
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

        // Check if user has owner role
        if (auth()->user()->role !== 'owner') {
            // Redirect based on user role
            switch (auth()->user()->role) {
                case 'admin':
                    return redirect('/admin/dashboard')->with('error', 'Access denied. Admin area only.');
                case 'customer':
                    return redirect('/customer/dashboard')->with('error', 'Access denied. Customer area only.');
                default:
                    return redirect('/home')->with('error', 'Unauthorized access.');
            }
        }

        return $next($request);
    }
}
