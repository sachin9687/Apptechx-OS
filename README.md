# Apptechx Business OS

A modular **PHP 8.3 + MySQL** SaaS platform.

## Requirements

- PHP 8.3+
- MySQL 8.0+
- Composer 2.x

## Setup

```bash
cp .env.example .env
composer install
php bootstrap.php
```

## Architecture

```
app/         — Core application layer (Controllers, Models, Services …)
modules/     — Feature modules (Auth, Dashboard, Billing, Users …)
config/      — Configuration files
database/    — Migrations, seeders, factories
public/      — Web root (index.php + assets)
resources/   — Views, language files, SCSS
routes/      — Route definitions
storage/     — Logs, cache, uploads, sessions
tests/       — Unit, Feature, Integration tests
```

## Modules

| Module   | Description                        |
|----------|------------------------------------|
| Auth     | Login, register, password reset    |
| Dashboard| KPIs, charts, summaries            |
| Billing  | Plans, subscriptions, invoices     |
| Users    | User management & roles            |
| Tenants  | Multi-tenant provisioning          |
| Settings | App & tenant settings              |
| Reports  | Analytics & report generation      |
