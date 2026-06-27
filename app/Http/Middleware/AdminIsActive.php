<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminIsActive
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (auth()->check() && !auth()->user()->is_active) {
            // Allow the pending route to be accessed even if not active
            if ($request->routeIs('admin.pending')) {
                return $next($request);
            }
            
            return redirect()->route('admin.pending');
        }

        return $next($request);
    }
}
