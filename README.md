# Pelican Sentry Tracing Plugin

Out-of-tree plugin scaffold for Pelican.

## What it does

- Declares `sentry/sentry-laravel` as a plugin dependency
- Adds a tiny `Server-Timing` header so you can compare browser timing with Sentry traces

## What still needs to happen in the host app

- Install the plugin into `plugins/sentry-tracing`
- Run Pelican's plugin composer step so the Sentry package is installed
- Set `SENTRY_LARAVEL_DSN`
- Set `SENTRY_TRACES_SAMPLE_RATE` or `traces_sample_rate` in Sentry config

## Caveat

This plugin can handle tracing cleanly, but Sentry exception bootstrap wiring is still owned by the host app's `bootstrap/app.php`.
