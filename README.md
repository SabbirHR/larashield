# Larashield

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
| Database | MySQL or MariaDB |

## Installation

```bash
composer require sabbirhr/larashield
php artisan larashield:install
```

`larashield:install` publishes the configuration, routes, controllers, models,
policies and traits, adds the auditing package, publishes the Sanctum and
auditing migrations, then runs the migrations and seeds the default setup.

The package adds its columns (`phone`, `gender`, `user_type`, `status`) to an
existing `users` table instead of replacing it, so installing into a normal
Laravel application does not drop your users.

If you prefer to run the steps yourself:

```bash
php artisan vendor:publish --tag=larashield-config
php artisan vendor:publish --tag=larashield-migrations
php artisan vendor:publish --tag=larashield-routes
php artisan migrate
```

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
  "message": "Login successful.",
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
- Installer command that publishes configs, routes, models and migrations

## Licence

MIT.
