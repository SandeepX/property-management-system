# Testing and Code Style

## Pest

The test suite uses **Pest 3** (`pestphp/pest`) with PHPUnit 11 under the hood.

### Configuration

`tests/Pest.php` binds base test classes/traits by directory:

- `Unit` tests use `Tests\TestCase`.
- `Feature` tests use `Tests\TestCase`, `RefreshDatabase`, and `Tests\Concerns\CreatesDomainData`.

`phpunit.xml` configures:

- SQLite in-memory database
- Array cache/session
- Array mailer
- Sync queue

All test environment entries use `force="true"` so container/host variables do not override the test setup. `tests/CreatesApplication.php` also mirrors the PHPUnit values into `$_SERVER` because PHP containers often use `variables_order=EGPCS`.

### Running Tests

```bash
./vendor/bin/pest
# or
php artisan test
# or composer shortcut
composer test
```

Inside Docker Compose:

```bash
docker compose exec app ./vendor/bin/pest
docker compose exec app ./vendor/bin/pint --test database/seeders tests
```

Run a specific file or filter:

```bash
./vendor/bin/pest tests/Feature/Api/ApiV1Test.php
./vendor/bin/pest --filter="manager request"
```

### Test Helpers

`tests/Concerns/CreatesDomainData.php` provides reusable helpers:

- `seedRoles()` — seeds role names via `RoleSeeder`.
- `makeLocation()` — creates province/district/municipality records.
- `makeUser()` — creates a user with hashed password and optional role.
- `giveRole()` — assigns a role by name.
- `makeProperty()` — creates supporting taxonomy/location data and a property, optionally with owner and `PropertyMoreInformation`.
- `makeBlog()` — creates a blog category and blog post.
- `makeManagerRequest()` — creates manager request fixtures.
- `makeTaxonomy()` — creates property category/subcategory/status fixtures.
- `apiPayload()` / `webPayload()` — legacy-compatible property payload builders for service tests.

### Test Coverage Areas

- Enums and model enum helpers.
- Model query scopes.
- Service workflows:
  - `PropertyService`
  - `PropertyVerificationService`
  - `ManagerRequestService`
  - `AuthService` / `UserService`
  - `ContactMessageService`, `SubscriberService`, `BlogService`, `NewsletterService`, `PropertyTaxonomyService`, `SiteContentService`
- API feature tests:
  - legacy validation envelope (HTTP 200 + `code: 404`)
  - login/provider/registration flows
  - bearer token protection/logout
  - property list/detail/filter/write validation
- Web feature tests:
  - login active/inactive behavior and logout
  - registration and confirmation
  - contact and subscriber flows
  - legacy validation redirect/flash keys
- Role login seeders (`AdminLoginSeeder`, `ManagerLoginSeeder`, `UserLoginSeeder`, `BloggerLoginSeeder`) and their demo login flows.
- Report repository binding/aggregates.
- Admin reports access (`Super Admin` allowed, others forbidden).

## Frontend Assets

Frontend CSS/JS are built with Tailwind CSS 4 and Vite 8:

```bash
npm ci
npm run build
```

`public/build` is generated output and is gitignored; Docker images build it automatically in their `assets` stage. The Vite build is configured in `vite.config.js`.

## Laravel Pint

Code style is handled by **Laravel Pint** (`laravel/pint`).

### Format Changed Files

```bash
./vendor/bin/pint --dirty
# or
composer format
```

### Check Style Without Changing Files

```bash
./vendor/bin/pint --test
# or
composer format:test
```

For day-to-day work use `--dirty` to format only modified/untracked work. The repository contains legacy files that may still be reported by a full-repository `pint --test`; avoid unrelated mass formatting unless explicitly desired.

Inside Docker Compose, pass the paths you want to check because `.git` is excluded from the image and `--dirty` is therefore host-only:

```bash
docker compose exec app ./vendor/bin/pint --test database/seeders tests
```

### Recommended Workflow

```bash
composer test
./vendor/bin/pint --dirty
composer test
```

Pint is configured implicitly with Laravel's preset; no custom `pint.json` is currently required.
