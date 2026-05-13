<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Not logged in → login
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Allow admin
        if (strtolower($user->role) === 'admin') {
            return $next($request);
        }

        // Not admin → redirect
        return redirect('/dashboard')->with('error', 'Admins only!');
    }
}