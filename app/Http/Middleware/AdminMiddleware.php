<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check 1: Is the user logged in?
        // Check 2: Does this user have is_admin = true?
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('admin.login')
                ->with('error', 'Access denied. Please log in with an administrator account.');
        }

        // Everything is valid -> allow the request to continue to the controller
        return $next($request);
    }
}