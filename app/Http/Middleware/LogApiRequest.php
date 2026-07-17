<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LogApiRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $startedAt = microtime(true);

        try {
            /** @var Response $response */
            $response = $next($request);
            $this->log($request, $startedAt, $response->getStatusCode());

            return $response;
        } catch (Throwable $exception) {
            $this->log($request, $startedAt, 500, $exception->getMessage());

            throw $exception;
        }
    }

    private function log(Request $request, float $startedAt, int $status, ?string $error = null): void
    {
        Log::channel('contact_requests')->info('API request', [
            'method' => $request->method(),
            'path' => $request->path(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => $status,
            'duration_ms' => (int) ((microtime(true) - $startedAt) * 1000),
            'payload' => $request->except(['password', 'token', 'api_key']),
            'error' => $error,
        ]);
    }
}
