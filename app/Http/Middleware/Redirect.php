<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Redirect
{
    public function handle(Request $request, Closure $next): Response
    {
        // if (Auth::check()) {
        //     return redirect()->route('dashboard');
        // }

        $user = Auth::user();

        if ($user) {
            if ($user->role === 'admin') {
                return redirect()->route('admindashboard');
            } elseif ($user->role === 'user') {
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}

