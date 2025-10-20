<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;

        if (!in_array($userRole, $roles)) {
            // Redirect to appropriate dashboard based on user's actual role
            $dashboardRoutes = [
                'employee' => 'dashboards.employee',
                'manager' => 'dashboards.manager', 
                'hr' => 'dashboards.hr',
                'ceo' => 'dashboards.ceo',
            ];
            
            $redirectRoute = $dashboardRoutes[$userRole] ?? 'dashboards.employee';
            
            return redirect()->route('dashboard')->with('error', 'Access denied. Insufficient permissions.');
        }

        return $next($request);
    }
}