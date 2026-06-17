<?php

namespace PelicanSentryPlugin\Providers;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

final class SentryConfigServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        app()->instance('pelican.sentry.bootstrap_started_at', hrtime(true));

        $sampleRate = $this->envFloat('SENTRY_SAMPLE_RATE', $this->envFloat('SENTRY_TRACES_SAMPLE_RATE', 0.1));

        config()->set('sentry.sample_rate', $sampleRate);
        config()->set('sentry.traces_sample_rate', $this->envFloat('SENTRY_TRACES_SAMPLE_RATE', $sampleRate));
        config()->set('sentry.ignore_exceptions', [
            AuthenticationException::class,
            ValidationException::class,
            NotFoundHttpException::class,
            AccessDeniedHttpException::class,
            TooManyRequestsHttpException::class,
        ]);
        config()->set('sentry.max_breadcrumbs', 25);
    }

    private function envFloat(string $key, float $default): float
    {
        $value = getenv($key);

        if ($value === false || $value === '') {
            $value = $_ENV[$key] ?? $_SERVER[$key] ?? null;
        }

        if ($value === null || $value === '') {
            return $default;
        }

        return max(0.0, min(1.0, (float) $value));
    }
}
