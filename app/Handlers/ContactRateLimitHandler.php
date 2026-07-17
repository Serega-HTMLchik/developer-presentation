<?php

namespace App\Handlers;

use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ContactRateLimitHandler
{
    public function ensureAllowed(Request $request): void
    {
        $maxAttempts = max(1, (int) config('contact.rate_limit.max_attempts', 5));
        $decaySeconds = max(1, (int) config('contact.rate_limit.decay_seconds', 60));
        $key = 'contact:'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);

            throw new ThrottleRequestsException(
                'Слишком много запросов. Попробуйте позже.',
                null,
                ['Retry-After' => $seconds, 'X-RateLimit-Reset' => now()->addSeconds($seconds)->timestamp]
            );
        }

        RateLimiter::hit($key, $decaySeconds);
    }
}
