<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, \Closure $next)
    {
        if (!$request->user()) {
            return response()->json([
                'message' => 'Unauthenticated',
                'errors' => [],
            ], 401);
        }

        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Forbidden',
                'errors' => [],
            ], 403);
        }

        return $next($request);
    }
}
