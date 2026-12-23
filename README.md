# Property Management System

A Laravel 13 / PHP 8.3 property management and real-estate platform running on PostgreSQL. The application supports public property discovery, owner and manager property workflows, admin verification/moderation, blogs, newsletters, contact messages, and admin reporting. Frontend assets are built with Tailwind CSS 4 and Vite 8.

This repository was upgraded from a legacy Laravel 5.8 codebase while preserving existing web flows and API response envelopes.

## Tech Stack

- PHP `^8.3`
- Laravel `^13.0`
- PostgreSQL (SQLite in-memory for the Pest test suite)
- Tailwind CSS 4 + Vite 8 (`laravel-vite-plugin`, `@tailwindcss/vite`) for frontend CSS/JS assets, replacing Bootstrap and Laravel Mix/webpack
- `spatie/laravel-permission` for role-based access control
- `laravel/ui` for legacy auth controllers and password reset scaffolding
- `intervention/image` v4 for image handling
- Pest 3 for testing
- Laravel Pint for code style
- Docker / Docker Compose (`app`, `nginx`, PostgreSQL, queue, scheduler, Mailpit)

## Documentation

- [Docker](docs/docker.md)
- [Demo Data and Accounts](docs/demo-data.md)
- [Architecture](docs/architecture.md)
- [PostgreSQL Setup and Migrations](docs/setup-postgresql.md)
- [Service Layer](docs/services.md)
- [File and Image Storage](docs/file-storage.md)
- [Enums](docs/enums.md)
- [Models and Query Scopes](docs/models-and-scopes.md)
- [Form Requests and Validation](docs/validation.md)
- [Report Repository](docs/reports-repository.md)
- [API Reference](docs/api.md)
- [Legacy Behavior and Upgrade Decisions](docs/legacy-behavior.md)
- [Livewire and Alpine Migration](docs/livewire-alpine.md)
- [Testing and Code Style](docs/testing-and-code-style.md)

## Docker Quick Start

Requires Docker Engine 24+ and Docker Compose v2. No host PHP, Composer, Node.js/npm, or PostgreSQL is needed.

```bash
docker compose up -d --build
```

Open `http://localhost:8000` for the application and `http://localhost:8025` for the Mailpit inbox. The `app` and `nginx` images compile Tailwind CSS/Vite assets in a Node 22 build stage, so `public/build` is generated automatically. The `app` container waits for PostgreSQL, runs migrations and idempotent seeders, and starts PHP-FPM; Nginx, the queue worker, and the scheduler start after it is healthy.

```bash
docker compose ps
docker compose logs -f app
docker compose exec app php artisan about
docker compose exec app ./vendor/bin/pest
docker compose down
```

See [Docker documentation](docs/docker.md) for services, volumes, environment variables, Mailpit, production builds, and troubleshooting.

## Local Quick Start (without Docker)

### 1. Requirements

- PHP 8.3+ with `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `gd` or `imagick` as required by the application
- Composer
- PostgreSQL 14+
- Node.js 22.12+ (or 20.19+) and npm for building Tailwind CSS/Vite assets

### 2. Install

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build
```

For active frontend work, keep `npm run dev` running instead of `npm run build` (see [Frontend Assets](#frontend-assets-tailwind-css--vite)).

### 3. Configure PostgreSQL

Create the database:

```bash
createdb property_management
```

Update `.env` if needed:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=property_management
DB_USERNAME=postgres
DB_PASSWORD=
DB_SSLMODE=prefer
```

### 4. Migrate and Seed

```bash
php artisan migrate --seed
```

For a fresh local database:

```bash
php artisan migrate:fresh --seed
```

The default seeders create the baseline roles (`Manager`, `Blogger`, `User`, `Super Admin`), site settings, about page content, and team categories, then seed comprehensive, idempotent demo content for every domain table, including read/unread notifications. Dedicated role login seeders (`AdminLoginSeeder`, `ManagerLoginSeeder`, `UserLoginSeeder`, `BloggerLoginSeeder`) create the demo accounts for admin, manager, owner, and blogger logins (all password `password123`); `DemoUserSeeder` runs all four together. Demo account, team, and testimonial photos are locally stored AI-generated portraits, and all branding artwork is custom Incognito artwork with no legacy marketplace assets. See [Demo Data and Accounts](docs/demo-data.md) for the demo logins, individual seeder commands, seeded properties/blogs, and idempotency details. Demo credentials are for local evaluation only.

After login, use the header account dropdown to open **Admin Dashboard** (`/admin`, `admin@incognito.test`) for live database statistics and recent activity, or **My Properties** / **Managed Properties** for owner and manager accounts (`user@incognito.test` / `manager@incognito.test`). The admin dashboard and notification pages are populated from the seeded data rather than hard-coded template values.

### 5. Run

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Frontend Assets (Tailwind CSS + Vite)

All CSS and JavaScript are compiled with Vite 8 and Tailwind CSS 4 through `vite.config.js`. Bootstrap core CSS/JS is no longer loaded, and Laravel Mix/webpack has been removed.

```bash
npm ci
npm run dev     # Vite dev server with hot reload (keep php artisan serve running)
npm run build   # production bundles in public/build
npm run watch   # rebuild on change without the dev server
```

- Vite entries are `resources/css/{app,frontend,frontend-theme,admin,admin-datatables,admin-custom}.css` and `resources/js/{app,frontend,admin}.js`, and Blade views load them with `@vite(...)`.
- `resources/css/compat.css`, `grid-compat.css`, `admin-overrides.css`, `datatables-compat.css`, and `legacy/*` preserve Bootstrap 4-style markup and the existing admin theme on top of Tailwind.
- `resources/js/legacy-ui.js` is a jQuery compatibility shim that keeps legacy modals, dropdowns, tabs, collapse, tooltips, popovers, carousels, scrollspy, and alert dismissal working without Bootstrap JS. Summernote, DataTables, Select2, and SweetAlert continue to use their existing vendor scripts.
- `public/build` is generated and gitignored. Run `npm run build` before serving locally without the dev server; Docker Compose builds assets automatically inside the image build.

See [Architecture](docs/architecture.md#frontend-assets) and [Legacy Behavior](docs/legacy-behavior.md#frontend-asset-compatibility) for details.

## Testing and Code Style

Tests use Pest with an in-memory SQLite database configured in `phpunit.xml`:

```bash
./vendor/bin/pest
# or
php artisan test
```

Run Laravel Pint on changed files:

```bash
./vendor/bin/pint --dirty
```

Composer shortcuts are also available:

```bash
composer test
composer format
```

Inside Docker Compose:

```bash
docker compose exec app ./vendor/bin/pest
# Pint: pass paths in Docker because .git is excluded from the image
docker compose exec app ./vendor/bin/pint --test database/seeders tests
```

## Project Structure

```text
app/
  Enums/                 PHP enums for legacy status/type values
  Http/
    Controllers/         Thin controllers delegating to services
    Requests/            Form Requests for API, Admin, and Frontend
    Resources/           API resources preserving legacy response shapes
  Providers/             Application, repository, and view-share providers
  Repositories/Reports/  Reporting repository contract and Eloquent implementation
  Services/              Business logic and workflow orchestration
  Traits/                Shared model helpers such as HasActiveStatus
resources/
  css/                   Tailwind entry points, compatibility CSS, and legacy themes
  js/                    Vite JS entries and legacy-ui.js jQuery plugin shim
  views/                 Blade templates loading assets with @vite
database/
  migrations/            PostgreSQL-compatible schema migrations
  seeders/               Roles, baseline site data, and idempotent demo data
tests/
  Feature/               Service, API, web-flow, scope, repository, admin tests
  Unit/                  Enum and model enum-helper tests
docs/                    Architecture, behavior, and Docker documentation
Dockerfile               Multi-stage PHP-FPM image with Tailwind/Vite assets stage (development and production targets)
docker-compose.yml       Local stack with Nginx, PostgreSQL, queue, scheduler, and Mailpit
docker/
  nginx/                 Nginx image (Tailwind/Vite assets stage + static public files) and site configuration
  php/                   Entrypoint, PHP ini, and PHP-FPM pool configuration
vite.config.js           Vite 8 + Tailwind CSS 4 build configuration
public/build/            Generated Vite manifest and hashed assets (gitignored)
```

## Key Routes

- Public frontend: `/`, `/all/properties`, `/search/advanced/properties`, `/blogs`, `/contact-us`, `/subscribe`
- Frontend auth: `/login`, `/register`, `/password/reset`
- Authenticated owner/manager area: `/profile`, `/property`, `/property/managers`, `/favourite-properties`
- Admin panel: `/admin` (requires `Super Admin` role)
- Admin reports: `/admin/reports`
- API prefix: `/api` (see [API Reference](docs/api.md))

## Role Names

The application authorizes by role name rather than legacy numeric role IDs:

| Role | Purpose |
| --- | --- |
| `Super Admin` | Admin panel, moderation, reporting, user/role management |
| `Manager` | Manages properties assigned by owners |
| `User` | Property owner / normal account |
| `Blogger` | Blog-related legacy role |

`RoleSeeder` seeds these roles in an order compatible with old fixture role IDs: `Manager`, `Blogger`, `User`, `Super Admin`.

## License

MIT
