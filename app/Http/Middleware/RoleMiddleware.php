<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // 1. Not authenticated at all → 401
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // 2. Authenticated but NOT an admin User (e.g. a Customer token)
        if (! $user instanceof \App\Models\User) {
            return response()->json([
                'message' => 'You do not have access to this resource.',
            ], 403);
        }

        // 3. Admin User but wrong role
        if (! in_array($user->role, $roles, true)) {
            return response()->json([
                'message' => 'You do not have permission to perform this action.',
            ], 403);
        }

        return $next($request);
    }
}
