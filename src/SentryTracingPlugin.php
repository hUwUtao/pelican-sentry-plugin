<?php

namespace PelicanSentryPlugin;

use Filament\Contracts\Plugin;
use Filament\Panel;
use PelicanSentryPlugin\Http\Middleware\SentryTimingMiddleware;

final class SentryTracingPlugin implements Plugin
{
    public function getId(): string
    {
        return 'sentry-tracing';
    }

    public function register(Panel $panel): void
    {
        $panel->middleware([
            SentryTimingMiddleware::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        // Sentry is installed via composer_packages and configured via env.
    }
}
