<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = ApiKey::query()
            ->with('user')
            ->where('key', $request->header('x-api-key'))
            ->first();

        if (! $apiKey) {
            return response()->json(['message' => 'Unauthenticated.'], Response::HTTP_UNAUTHORIZED);
        }

        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}
