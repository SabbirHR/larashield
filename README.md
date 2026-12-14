# Larashield

[![tests](https://github.com/SabbirHR/larashield/actions/workflows/tests.yml/badge.svg)](https://github.com/SabbirHR/larashield/actions/workflows/tests.yml)
[![Packagist](https://img.shields.io/packagist/v/sabbirhr/larashield)](https://packagist.org/packages/sabbirhr/larashield)

Authentication, authorisation and API scaffolding for Laravel.

Larashield gives a Laravel application a complete starting point for user
management: register and login with Sanctum tokens, roles and permissions with
groups, policies, profile and password endpoints, audit logging, and a
consistent JSON response format built on
[marcin-orlowski/laravel-api-response-builder](https://github.com/MarcinOrlowski/laravel-api-response-builder).

## Requirements

| Requirement | Version |
| --- | --- |
| PHP | 8.3 or newer |
| Laravel | 12 or 13 (Sanctum 4) |
| Database | MySQL, MariaDB or SQLite |

## Installation

```bash
composer require sabbirhr/larashield
php artisan larashield:install
```

`larashield:install` publishes the Sanctum and auditing migrations, publishes
the package configuration and routes, adds `owen-it/laravel-auditing` to your
`composer.json` if it is missing, runs the migrations, then seeds the default
roles, permissions and users.

The package adds its columns (`phone`, `gender`, `user_type`, `status`) to an
existing `users` table instead of replacing it, so installing into a normal
Laravel application does not drop your users.

If you prefer to run the steps yourself:

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan vendor:publish --tag=larashield-config
php artisan vendor:publish --tag=larashield-migrations
php artisan vendor:publish --tag=larashield-routes
php artisan migrate
```

The auditing migration and seed data are handled by `larashield:install`.

## Configuration

After publishing, `config/larashield.php` controls the package:

| Key | Purpose |
| --- | --- |
| `timezone` | Application timezone applied on boot (default `Asia/Dhaka`) |
| `auth_guard` | Guard used for the package routes (default `sanctum`) |

Policies are registered automatically for the user, role and permission group
models, so a new application is authorised by default instead of open.

## Routes

All routes are prefixed with `api/v1` and are published into
`routes/api/api_larashield.php`, so your own `routes/api.php` is never
overwritten.

| Method | URI | Auth | Description |
| --- | --- | --- | --- |
| POST | `/api/v1/register` | No | Register a user |
| POST | `/api/v1/login` | No | Login and receive a Sanctum token |
| POST | `/api/v1/logout` | Sanctum | Revoke the current token |
| GET | `/api/v1/profile` | Sanctum | Current user profile |
| POST | `/api/v1/profile` | Sanctum | Update the current user profile |
| POST | `/api/v1/change-password` | Sanctum | Change the current password |
| GET/POST/PUT/DELETE | `/api/v1/users` | Sanctum | User resource |
| GET/POST/PUT/DELETE | `/api/v1/roles` | Sanctum | Role resource |
| GET/POST/DELETE | `/api/v1/permission-groups` | Sanctum | Permission groups |
| GET | `/api/v1/audit-logs` | Sanctum | Audit trail (owen-it/laravel-auditing) |

## Response format

Every endpoint returns the same envelope, so clients do not special-case
errors:

```json
{
  "success": true,
  "code": 200,
  "locale": "en",
  "message": "Login successful",
  "data": {
    "user": {},
    "token": "1|..."
  }
}
```

`Larashield\Support\ResponseBuilder\Constants\ApiCodes` exposes the status
constants, and the `ResponseHelperTrait` provides `successResponse()` and error
helpers inside your own controllers.

## Testing with Postman

```http
POST /api/v1/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

Store the token returned in `data.token`, then send it with protected requests:

```http
Authorization: Bearer {{auth_token}}
```

## What is included

- Sanctum token authentication with register, login and logout
- Roles, permissions and permission groups (spatie/laravel-permission)
- Policies for users, roles and permission groups
- Profile update and password change endpoints with validation
- Audit logging for model changes
- Standard API response envelope and status codes
- Installer command that publishes configs and migrations, then migrates and seeds

## Tests

The suite runs on Orchestra Testbench against SQLite and covers package
discovery, route and policy registration, the guarded `users` migration,
registration, login, token revocation and the response envelope:

```bash
composer update
vendor/bin/phpunit
```

GitHub Actions runs the suite on PHP 8.3 and 8.4 against Laravel 12 and 13.

## Licence

MIT.
