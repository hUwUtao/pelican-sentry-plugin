<?php

namespace PelicanSentryPlugin;

use Filament\Contracts\Plugin;
use Filament\Panel;
use PelicanSentryPlugin\Http\Middleware\SentryTimingMiddleware;
use PelicanSentryPlugin\Providers\SentryConfigServiceProvider;

final class SentryTracingPlugin implements Plugin
{
    public function getId(): string
    {
        return 'sentry-tracing';
    }

    public function register(Panel $panel): void
    {
        app()->register(SentryConfigServiceProvider::class);

        $panel->middleware([
            SentryTimingMiddleware::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        // Sentry is installed by Pelican via the plugin composer package list.
    }
}
