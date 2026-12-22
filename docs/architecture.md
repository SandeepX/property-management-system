# Architecture

This application was rebuilt on Laravel 13 with a service-oriented architecture while keeping legacy routes, views, and API contracts intact.

## Request Lifecycle

1. `bootstrap/app.php` configures routing, middleware aliases, exception handling, commands, and the weekly schedule.
2. Web routes are loaded under the `web` middleware group with the `App\Http\Controllers` namespace.
3. API routes are loaded under the `api` middleware group, prefixed with `/api`, and use the `App\Http\Controllers\Api\V1` namespace.
4. Form Requests validate all incoming input before it reaches a controller.
5. Controllers remain thin: they validate through Form Requests, call a service, and build a response.
6. Services orchestrate business logic, model persistence, notifications, and edge-case guards.
7. Models expose query scopes so filtering and status queries are reusable and readable.
8. The report repository aggregates data for the admin report page and any future reporting consumers.

## Layer Responsibilities

### Controllers

- Located in `app/Http/Controllers`.
- API controllers live in `app/Http/Controllers/Api/V1`.
- Admin controllers live in `app/Http/Controllers/Admin`.
- Frontend controllers live in `app/Http/Controllers/Frontend`.
- Controllers no longer contain inline validation or large business workflows.
- Legacy response helpers and redirects remain in controllers/services where required to preserve behavior.

### Form Requests

- `app/Http/Requests/Api/V1` contains API requests extending `ApiFormRequest`.
- `app/Http/Requests/Admin` contains admin panel requests.
- `app/Http/Requests/Frontend` contains frontend requests.
- Web requests that need legacy flash context use `HandlesLegacyValidation`.
- See [Form Requests and Validation](validation.md).

### Services

- Located in `app/Services`.
- Contain business logic for authentication, properties, verification, manager requests, users, blogs, newsletters, taxonomy, site content, contact messages, subscribers, addresses, and notifications.
- See [Service Layer](services.md).

### Enums

- Located in `app/Enums`.
- Centralize allowed values, labels, colors, and legacy boolean conversions for status/type fields.
- Model attributes remain plain strings/integers where legacy Blade views compare them directly.
- See [Enums](enums.md).

### Models and Scopes

- Eloquent models remain in `app/`.
- Reusable query scopes cover verification status, featured status, categories, sale status, price/area ranges, bedrooms/bathrooms, location, ownership, manager state, publishing, and more.
- See [Models and Query Scopes](models-and-scopes.md).

### Repositories

- Reporting is the only repository concern.
- `App\Repositories\Reports\Contracts\ReportRepositoryInterface` is bound to `EloquentReportRepository` in `RepositoryServiceProvider`.
- Legacy API repositories under `app/Repository/Api` were removed in favor of services.
- See [Report Repository](reports-repository.md).

## Providers

- `AppServiceProvider`: general application bootstrapping.
- `RepositoryServiceProvider`: binds the report repository contract.
- `ViewShareProvider`: lazily shares site settings, sponsors, property statuses, municipals, and admin/frontend notification counts with views.

## Middleware and Authorization

Middleware aliases are registered in `bootstrap/app.php`:

| Alias | Class/Behavior |
| --- | --- |
| `role` | `Spatie\Permission\Middleware\RoleMiddleware` |
| `user-manager` | Allows authenticated users with `User` or `Manager` role |
| `isOnlyUser` | Restricts access to `User` role flows |
| `isOnlyManager` | Restricts access to `Manager` role flows |

Admin routes use `auth` plus `role:Super Admin`. Role checks use names such as `Super Admin`, `Manager`, `User`, and `Blogger`; numeric role IDs from the legacy application were removed.

## Notifications and Queues

- `NotificationService` centralizes email and in-app notification sending.
- Legacy notification class name `ContactMessageNotificaiton` is intentionally preserved.
- Notification calls guard against missing related users/managers/property information.
- `UpdateProfileNotificationCommand` is registered and scheduled weekly in `bootstrap/app.php`.
- Newsletter delivery is queued through `SendNewsLetterMail`.

## Frontend Assets

- CSS and JavaScript are built with **Tailwind CSS 4** and **Vite 8** through `laravel-vite-plugin` and `@tailwindcss/vite`; Laravel Mix/webpack and Bootstrap core CSS/JS were removed.
- `vite.config.js` declares the CSS entries (`resources/css/app.css`, `frontend.css`, `frontend-theme.css`, `admin.css`, `admin-datatables.css`, `admin-custom.css`) and JS entries (`resources/js/app.js`, `frontend.js`, `admin.js`), and writes hashed assets plus `manifest.json` to `public/build`.
- Blade layouts and partials load the bundles with `@vite(...)`. Separate `@vite` calls preserve the historical CSS load order (compatibility base, legacy theme, admin overrides, DataTables).
- Tailwind uses CSS-first configuration (`@import "tailwindcss" source(none)`) with explicit `@source` paths to `resources/views` and `resources/js`, so `public/backend/node_modules` is never scanned for utility candidates.
- `resources/css/compat.css`, `grid-compat.css`, `admin-overrides.css`, `datatables-compat.css`, and `resources/css/legacy/*` keep legacy Bootstrap 4-style markup, admin theme tokens, responsive grids, and DataTables styling working without Bootstrap's compiled CSS.
- `resources/js/legacy-ui.js` installs a Bootstrap-compatible jQuery plugin shim (`modal`, `dropdown`, `tab`, `collapse`, `tooltip`, `popover`, `carousel`, `scrollspy`, `alert`) and delegated `data-toggle`/`data-dismiss`/`data-slide` handlers. `resources/js/{app,frontend,admin}.js` install it for the legacy inline and vendor scripts (Summernote, DataTables, Select2, SweetAlert).
- Legacy parse-time jQuery plugin calls are wrapped in DOM-ready blocks so deferred Vite modules initialize after jQuery and the shim have loaded.

## Container Runtime

A `Dockerfile` with an `assets` Node 22 stage, `base`, `vendor-prod`, `development`, and `production` targets and a `docker-compose.yml` stack provide PHP-FPM, Nginx, PostgreSQL, a queue worker, the scheduler, and Mailpit. Both the `app` and `nginx` image builds compile Tailwind CSS/Vite assets in a Node stage and copy `public/build` into the image, so no host Node.js or npm is needed. Compose mounts shared volumes for PostgreSQL data, uploaded images in `public/common/images`, and storage logs. See [Docker](docker.md) for commands and production notes.

## Upgrade Summary

- Re-platformed directly from Laravel 5.8 to Laravel 13 on PHP 8.3+.
- Replaced removed auth scaffolding with `laravel/ui` ^4.6.
- Moved route, middleware, command, and schedule configuration into `bootstrap/app.php`.
- Migrated schema and seeders to PostgreSQL-compatible Laravel 13 migrations.
- Replaced legacy helper dependencies and custom image handling implementations where needed.
- Replaced Bootstrap and Laravel Mix/webpack with Tailwind CSS 4 and Vite 8 plus compatibility CSS and a jQuery UI shim for legacy views.
- Preserved legacy API HTTP status conventions and validation envelopes.
- Preserved legacy web validation redirect/session flash behavior, including keys such as `tabName`, `oldFields`, `review`, `request`, and `phone`.
