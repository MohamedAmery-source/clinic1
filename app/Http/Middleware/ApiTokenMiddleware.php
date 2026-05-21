<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();
        if (!$plainToken) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $hashedToken = hash('sha256', $plainToken);
        $user = User::where('api_token', $hashedToken)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Invalid token.',
            ], 401);
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
