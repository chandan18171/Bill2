<?php

namespace App\Http\Middleware; // Define the namespace for the middleware

use Closure; // Import the Closure class
use Illuminate\Http\Request; // Import the Request class
use Illuminate\Support\Facades\Auth; // Import the Auth facade to check login status
use Symfony\Component\HttpFoundation\Response; // Import the Response class

class AuthMiddleware // Define the AuthMiddleware class
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response // Handle method is called before the request reaches the controller
    {
        // Check if the user is NOT logged in
        if (!Auth::check()) { 
            // If not logged in, redirect them to the login page
            return redirect('/login')->with('error', 'You must be logged in to access this page.');
        }

        // If logged in, allow the request to proceed to the next step
        return $next($request);
    }
}
