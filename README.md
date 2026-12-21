# Booking Platform API

A **Laravel 11** backend for an experiences and stays booking platform, with separate **guest** and **host** APIs and a Filament admin panel.

## Stack
Laravel 11 · PHP 8.2 · Sanctum · Socialite · Filament 3 · Spatie Media Library · S3 · Mailgun · Twilio · FCM · reCAPTCHA v3 · localization · Telescope · Docker (app, nginx, cron)

## What's inside
- **Two API surfaces (v1):** guest (`User`) and host (`Host`): auth with OTP, profiles, bookings, experiences, reviews, notifications
- **Booking lifecycle with events:** approve, reject, pay, cancel, cancel by host and auto-cancel, each one firing an event and a notification listener
- **Layered design:** ~100 services and ~50 repositories, with controllers kept thin
- **Background work:** 20 queued jobs and 11 scheduled console commands, with cron running in Docker
- **Payments and push:** payment classes and Firebase Cloud Messaging
- **150 migrations** · Pest tests for auth and profile

## Run locally
```bash
cp .env.example .env
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```
