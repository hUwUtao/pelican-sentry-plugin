<?php

namespace PelicanSentryPlugin\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SentryTimingMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $requestStartedAt = hrtime(true);
        $bootstrapStartedAt = app()->bound('pelican.sentry.bootstrap_started_at')
            ? app('pelican.sentry.bootstrap_started_at')
            : null;
        $bootstrapDurationMs = is_int($bootstrapStartedAt) || is_float($bootstrapStartedAt)
            ? ($requestStartedAt - $bootstrapStartedAt) / 1_000_000
            : null;

        $response = $next($request);

        $requestDurationMs = (hrtime(true) - $requestStartedAt) / 1_000_000;
        $metrics = [
            'plugin;dur=' . number_format($requestDurationMs, 2, '.', ''),
        ];

        if ($bootstrapDurationMs !== null) {
            $metrics[] = 'bootstrap;dur=' . number_format($bootstrapDurationMs, 2, '.', '');
        }

        $existing = $response->headers->get('Server-Timing');

        $response->headers->set('Server-Timing', $existing ? $existing . ', ' . implode(', ', $metrics) : implode(', ', $metrics));

        return $response;
    }
}
