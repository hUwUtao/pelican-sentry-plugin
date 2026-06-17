<?php

namespace PelicanSentryPlugin\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SentryTimingMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $startedAt = hrtime(true);

        $response = $next($request);

        $durationMs = (hrtime(true) - $startedAt) / 1_000_000;
        $metric = 'plugin;dur=' . number_format($durationMs, 2, '.', '');
        $existing = $response->headers->get('Server-Timing');

        $response->headers->set('Server-Timing', $existing ? $existing . ', ' . $metric : $metric);

        return $response;
    }
}
