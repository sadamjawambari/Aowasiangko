<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow login routes
        if ($request->routeIs('admin.login*')) {
            return $next($request);
        }
        
        // Check if admin is logged in
        if (!session('admin_email')) {
            return redirect()->route('admin.login');
        }
        
        return $next($request);
    }
}
