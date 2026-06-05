<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'])) {
            return $next($request);
        }
        $idempotencyKey = $request->header('Idempotency-Key');
        if (!$idempotencyKey) {
            return $next($request); 
        }
        $cacheKey = "idempotency_:{$idempotencyKey}";
        if (Cache::has($cacheKey)) {
            $savedResponse = Cache::get($cacheKey);
            return response($savedResponse['content'], $savedResponse['status'])
                ->withHeaders($savedResponse['headers'])
                ->header('X-Cache-Idempotency', 'HIT');
        }       
        $response = $next($request);
        if ($response->isSuccessful() || $response->isClientError()) {
            Cache::put($cacheKey, [
                'content' => $response->getContent(),
                'status'  => $response->getStatusCode(),
                'headers' => $response->headers->all(),
            ], now()->addHours(24));
        }

        return $response;
    }
}
