<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsSuperadminOrAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is superadmin or admin
        if($request->user()->isSuperadmin() || $request->user()->isAdmin()){
            return $next($request);
        }
        // Redirect to dashboard
        return redirect()->route('dashboard');
        
    }
}
