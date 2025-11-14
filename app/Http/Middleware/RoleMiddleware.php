<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }
        
        // Cek apakah user memiliki salah satu role yang diizinkan
        if (in_array($request->user()->role, $roles)) {
            return $next($request);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Forbidden - Insufficient permissions'
        ], 403);
    }
}
