# Pelican Sentry Tracing Plugin

Out-of-tree plugin scaffold for Pelican.

## What it does

- Declares `sentry/sentry-laravel` as a plugin composer package
- Adds `Server-Timing` headers for request time and bootstrap time so you can compare browser timing with Sentry traces
- Respects `SENTRY_SAMPLE_RATE` and `SENTRY_TRACES_SAMPLE_RATE` from the host environment, with a 10% fallback
- Ignores common noisy exceptions and caps breadcrumb volume

## What still needs to happen in the host app

- Install the plugin into `plugins/sentry-tracing`
- Run `php artisan p:plugin:composer`
- Set `SENTRY_LARAVEL_DSN`
- Set `SENTRY_SAMPLE_RATE` and/or `SENTRY_TRACES_SAMPLE_RATE` in the host environment if you want values other than the fallback

## Caveat

This plugin relies on Pelican's plugin composer step to install the Sentry package into the host app and Laravel package discovery to register the config provider.
