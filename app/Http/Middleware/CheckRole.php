<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckRole 
{
    /**
     * Handle an incoming request. 
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Use web guard explicitly
        $user = Auth::guard('web')->user();

        if (!$user) {
            Log::info('CheckRole: No authenticated user');
            return redirect('/login');
        }

        Log::info('CheckRole: User role=' . $user->role . ', allowed roles=' . implode('|', $roles));

        $userRoleLower = strtolower($user->role);
        $rolesLower = array_map('strtolower', $roles);
        if (!in_array($userRoleLower, $rolesLower)) {
            Log::warning('CheckRole: Unauthorized access attempt', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'allowed_roles' => $roles,
                'path' => $request->path(),
            ]);
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
