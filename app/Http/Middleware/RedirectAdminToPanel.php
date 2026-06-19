<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectAdminToPanel
{
    public function handle(Request $request, Closure $next) {
        if (Auth::check() && Auth::user()->role === 'admin') {
            if (!$request->is('admin', 'admin/*', 'logout')) {
                return redirect()->route('admin.dashboard');
            }
        }

        return $next($request);
    }
}
