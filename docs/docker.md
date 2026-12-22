# Docker

The application ships with a multi-stage `Dockerfile`, an Nginx image, and a `docker-compose.yml` stack for local development and evaluation.

## Stack

| Service | Image / Build | Purpose | Host port |
| --- | --- | --- | --- |
| `nginx` | `docker/nginx/Dockerfile` (`nginx:1.27-alpine`) | Serves static assets and forwards PHP requests to `app:9000` | `8000` (`APP_PORT`) |
| `app` | `Dockerfile` target `development` | PHP 8.3 FPM application, migrations/seeders on startup | internal `9000` |
| `queue` | Same app image | Runs `php artisan queue:work` as `www-data` | none |
| `scheduler` | Same app image | Runs `php artisan schedule:work` as `www-data` | none |
| `db` | `postgres:16-alpine` | PostgreSQL 16 with a persistent data volume | internal `5432` |
| `mailpit` | `axllent/mailpit:v1.21` | Catches all locally sent SMTP mail | `8025` (`MAILPIT_PORT`) |

The app image is PHP 8.3 FPM on Alpine and includes `pdo_pgsql`, `pgsql`, `pdo_sqlite`, `gd` (Freetype/JPEG/WebP), `exif`, `pcntl`, `mbstring`, `opcache`, and the other extensions required by Laravel and Intervention Image. PHP upload/post limits are raised to 64 MB in `docker/php/conf.d/app.ini`.

## Quick Start

Requirements: Docker Engine 24+ and Docker Compose v2 (`docker compose version`).

From the repository root:

```bash
docker compose up -d --build
```

Both the `app` and `nginx` images include a Node 22 `assets` stage that runs `npm ci && npm run build`, so Tailwind CSS/Vite assets are compiled into `public/build` during the image build. Host Node.js/npm is not required, and no separate frontend build step is needed before `docker compose up`.

Open:

- Application: <http://localhost:8000>
- Health endpoint: <http://localhost:8000/up>
- API base: <http://localhost:8000/api>
- Mailpit inbox: <http://localhost:8025>

No host `.env` or local PHP/PostgreSQL installation is required. Compose provides safe development defaults (including a development-only `APP_KEY`). If a local `.env` file exists, Compose automatically reads matching variables from it for interpolation; `DB_HOST`, `MAIL_MAILER`/host/port defaults, and other container connection settings are still set by Compose.

### What happens on first start

1. `db` starts and waits until `pg_isready` succeeds.
2. `app` starts as root, prepares writable directories, waits for PostgreSQL, and with `RUN_MIGRATIONS=true` and `RUN_SEEDERS=true` runs:
   - `php artisan migrate --force`
   - `php artisan db:seed --force`
3. `app` starts PHP-FPM and becomes healthy on port `9000`.
4. `nginx` starts after `app` is healthy.
5. `queue` and `scheduler` start after `app` is healthy and run as `www-data`.

Seeders are idempotent, so restarting or recreating containers does not duplicate rows or overwrite customised settings. On startup the entrypoint adds baseline roles/settings plus demo locations, taxonomy, accounts, team members, properties, blogs, site content, and engagement records. See [Demo Data and Accounts](demo-data.md) for the demo credentials (password `password123`) and seeded content.

Check status and logs:

```bash
docker compose ps
docker compose logs -f app
docker compose logs -f nginx
docker compose logs -f queue
docker compose logs -f scheduler
```

Stop the stack:

```bash
docker compose down
```

Remove all local data as well (database, uploaded images, storage logs):

```bash
docker compose down -v
```

## Volumes

| Volume | Mounted in | Purpose |
| --- | --- | --- |
| `postgres_data` | `db:/var/lib/postgresql/data` | PostgreSQL data |
| `public_uploads` | `app:/var/www/html/public/common/images` and `nginx:/var/www/html/public/common/images:ro` | Uploaded property/blog/user content images, shared between PHP and Nginx |
| `storage_logs` | `app`, `queue`, `scheduler` at `/var/www/html/storage/logs` | Laravel application logs |

Uploaded files are written to `public/common/images` by `ImageService`/services, so the shared `public_uploads` volume is required for newly uploaded images to be visible through Nginx.

## Common Commands

Run Artisan commands inside the app container:

```bash
docker compose exec app php artisan about
docker compose exec app php artisan migrate:status
docker compose exec app php artisan route:list
docker compose exec app php artisan optimize:clear
```

Open a shell or Tinker:

```bash
docker compose exec app sh
docker compose exec app php artisan tinker
```

Inspect PostgreSQL:

```bash
docker compose exec db psql -U "${DB_USERNAME:-property_app}" -d "${DB_DATABASE:-property_management}"
```

When the host `.env` uses `DB_USERNAME=postgres`, use that user instead:

```bash
docker compose exec db psql -U postgres -d property_management
```

Run a destructive fresh migration and seed:

```bash
docker compose exec app php artisan migrate:fresh --seed --force
```

Run Pest and Pint inside the development image:

```bash
docker compose exec app ./vendor/bin/pest
# Pint: pass paths in Docker because .git is excluded from the image
docker compose exec app ./vendor/bin/pint --test database/seeders tests
```

Tests use the in-memory SQLite configuration from `phpunit.xml`, not the Compose PostgreSQL database. `phpunit.xml` uses `force="true"` on test environment values, and `tests/CreatesApplication.php` mirrors them into `$_SERVER` so container environment variables cannot leak into the test environment.

## Rebuilding After Changes

Compose uses the built development image without bind mounts, so source changes require rebuilding/recreating the app-derived services:

```bash
docker compose up -d --build
```

Only rebuild the app image:

```bash
docker compose build app
docker compose up -d
```

If you only change PHP/Nginx config or code, `up -d --build` recreates the affected containers and keeps the named volumes. Image builds also recompile Tailwind CSS/Vite assets into `public/build`; rebuild both `app` and `nginx` after CSS/JS changes so Nginx serves the latest hashed files:

```bash
docker compose build app nginx
docker compose up -d
```

### Refreshing Demo Images in Docker

`public_uploads` is a named volume, so files removed from the repository remain in an existing volume after a rebuild. To replace an older demo upload volume with the current baked-in images while keeping the database and other volumes, remove only that volume and recreate the stack:

```bash
docker compose down
docker volume rm property-management-system_public_uploads
docker compose up -d --build
```

Database seeders upgrade legacy demo image filenames on startup, so existing seeded records point at the refreshed files. The app entrypoint also copies the cache-busted Incognito logo/favicon files (`incognito-logo.png`, `incognito-favicon.png`) into an existing `public_uploads` volume when missing and removes the legacy-named logo placeholders. Use `docker compose down -v` instead when you also want to reset PostgreSQL and storage logs (for example, for a completely fresh demo).

## Mailpit

Local Docker mail is routed to Mailpit by Compose regardless of the host `.env` mailer:

- Web UI: <http://localhost:8025>
- SMTP from app/queue: `mailpit:1025`

You can override the Docker mail settings without changing `.env`:

```bash
DOCKER_MAIL_MAILER=smtp \
DOCKER_MAIL_HOST=your-smtp-host \
DOCKER_MAIL_PORT=587 \
docker compose up -d
```

If you want to use host `.env` mail values, remove or override the `MAIL_*` entries in `docker-compose.yml`.

## Environment Variables

Compose reads `.env` in the project root for interpolation when present, then applies the defaults below. Environment variables set in the shell override `.env`.

| Variable | Default | Notes |
| --- | --- | --- |
| `APP_PORT` | `8000` | Host port mapped to Nginx port 80 |
| `APP_URL` | `http://localhost:8000` | Set to the public URL; if changing `APP_PORT`, update `APP_URL` too |
| `APP_KEY` | development-only fallback in `docker-compose.yml` | Always set a unique key for shared/production environments (`php artisan key:generate --show`) |
| `APP_ENV` | `local` | Use `production` for production |
| `APP_DEBUG` | `true` | Use `false` for production |
| `DB_DATABASE` | `property_management` | PostgreSQL database name |
| `DB_USERNAME` | `property_app` | PostgreSQL user; `.env` with `DB_USERNAME=postgres` overrides it |
| `DB_PASSWORD` | `secret` | PostgreSQL password; must match across `db` and `app` |
| `MAILPIT_PORT` | `8025` | Host port for the Mailpit web UI |
| `APP_DOCKER_TARGET` | `development` | Set to `production` to build the non-dev image through Compose |
| `DOCKER_MAIL_MAILER` | `smtp` | Override only for Docker-local mail testing |
| `DOCKER_MAIL_HOST` | `mailpit` | Override only for Docker-local mail testing |
| `DOCKER_MAIL_PORT` | `1025` | Override only for Docker-local mail testing |

If you change `DB_DATABASE`, `DB_USERNAME`, or `DB_PASSWORD` after first startup, either update the role/database inside PostgreSQL or recreate the database volume with `docker compose down -v` before starting again.

Additional application variables from `.env` are passed through when present: `APP_NAME`, locale, logging, session/cache settings, social OAuth client IDs/secrets, Firebase key, and dynamic domain name.

## Entrypoint Behavior

`docker/php/entrypoint.sh` controls container startup:

| Variable | Default | Behavior |
| --- | --- | --- |
| `RUN_MIGRATIONS` | `false` in image; `true` on Compose `app` | Runs `php artisan migrate --force` before starting the command |
| `RUN_SEEDERS` | `false` in image; `true` on Compose `app` | Runs `php artisan db:seed --force` |
| `WAIT_FOR_DB` | `true` in image; `false` on `queue`/`scheduler` | Waits for PostgreSQL using a PDO connection check |
| `DB_WAIT_ATTEMPTS` | `60` | Number of 2-second wait attempts before failing |

The entrypoint also creates required storage/cache directories, syncs the cache-busted Incognito brand logo/favicon into the shared images volume, ensures `storage`, `bootstrap/cache`, and `public/common/images` are writable by `www-data`, creates the `public/storage` symlink if missing, and requires `APP_KEY` when starting PHP-FPM.

PHP-FPM runs as the root master process with workers under `www-data`. Queue and scheduler commands are executed via `su-exec www-data`.

## Production Build

The default final stage of the root `Dockerfile` is `production`; Compose explicitly targets `development` so dev tools (Pest/Pint) are available locally.

Build the production image:

```bash
docker build --target production -t property-management-system:prod .
```

The production image:

- Compiles Tailwind CSS/Vite assets in the `assets` Node 22 stage and copies `public/build` into the image
- Installs Composer dependencies with `--no-dev`
- Uses an optimized classmap-authoritative autoloader
- Excludes Pest, Pint, PHPUnit and other dev packages
- Sets image defaults `APP_ENV=production` and `APP_DEBUG=false`
- Still expects runtime configuration for `APP_KEY`, `APP_URL`, database, mail, and other environment variables

For a production-like stack through the provided Compose file:

```bash
APP_DOCKER_TARGET=production \
APP_ENV=production \
APP_DEBUG=false \
APP_KEY="base64:..." \
APP_URL=https://example.com \
DB_PASSWORD='replace-me' \
docker compose up -d --build
```

Before using that in production, also:

1. Replace the development-only `APP_KEY` fallback with a secret from your secret manager.
2. Use a strong database password and do not publish Mailpit publicly.
3. Configure real SMTP settings instead of Mailpit.
4. Put TLS termination/reverse proxy in front of Nginx.
5. Replace the Nginx `fastcgi_pass app:9000` host with your service name if you split the services further.
6. Decide whether the `app` service should run migrations automatically; for multi-replica deployments set `RUN_MIGRATIONS=false` and run migrations as a release job.
7. Persist `public_uploads` and `storage_logs` on durable storage.

## Files

- `Dockerfile` — multi-stage PHP-FPM image with `assets` (Node 22 Tailwind/Vite build), `base`, `vendor-prod`, `development`, and `production` stages
- `docker-compose.yml` — local stack (`app`, `nginx`, `queue`, `scheduler`, `db`, `mailpit`)
- `.dockerignore` — excludes local secrets, VCS, host `vendor`/`node_modules`, generated `public/build` and `public/hot`, caches, logs, and compiled views from the build context
- `vite.config.js` — Vite 8 + Tailwind CSS 4 entry points and build configuration (`public/build`)
- `resources/css/` and `resources/js/` — Tailwind entry points, compatibility CSS, legacy theme extraction, and jQuery UI shim compiled by Vite
- `docker/php/entrypoint.sh` — startup sequence
- `docker/php/conf.d/app.ini` — PHP limits/OPcache settings
- `docker/php/php-fpm.conf` — FPM pool settings and environment passthrough (`clear_env = no`)
- `docker/nginx/Dockerfile` — Nginx image with a Node 22 `assets` build stage plus static public assets
- `docker/nginx/default.conf` — Laravel Nginx site configuration

## Troubleshooting

- **`APP_KEY is not set`**: Compose has a development fallback, but a direct `docker run` must pass `-e APP_KEY=...`.
- **Port already in use**: Set `APP_PORT=8080` and `APP_URL=http://localhost:8080`, or `MAILPIT_PORT=8026` and restart Compose.
- **Database authentication failed**: The PostgreSQL volume keeps the credentials from initial creation. Changing `DB_USERNAME`/`DB_PASSWORD` later requires updating PostgreSQL or recreating the volume with `docker compose down -v`.
- **New code is not running**: Compose bakes the code into the image; run `docker compose up -d --build`.
- **New CSS/JS changes are missing or return 404 under `/build/`**: Both the `app` and `nginx` images compile Vite assets in their Node `assets` stage. Rebuild them together with `docker compose build app nginx && docker compose up -d`, and avoid relying on a host-built `public/build` (it is excluded from the build context by `.dockerignore`).
- **Uploaded images return 404**: Confirm the `public_uploads` volume is mounted on both `app` and `nginx`, then check `docker compose logs nginx`.
- **Mail not in Mailpit**: Check `docker compose logs app | grep -i mail` and confirm no `MAIL_*` overrides in a custom Compose file.
- **Tests fail with 419 inside Docker**: Ensure `tests/CreatesApplication.php` syncs `phpunit.xml` values into `$_SERVER`; do not run tests against the Compose PostgreSQL database.
