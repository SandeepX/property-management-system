# PostgreSQL Setup and Migrations

PostgreSQL is the production and local default database. The test suite uses SQLite in-memory for speed. For a containerized PostgreSQL stack, see [Docker](docker.md).

## Requirements

- PHP extension `pdo_pgsql`
- PostgreSQL database
- A database user with create/alter/insert privileges

Check the PHP extension:

```bash
php -m | grep -i pgsql
```

## Create the Database

```bash
createdb property_management
```

Or through `psql`:

```sql
CREATE DATABASE property_management;
```

## Environment Configuration

`.env.example` defaults to PostgreSQL:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=property_management
DB_USERNAME=postgres
DB_PASSWORD=
DB_SSLMODE=prefer
```

Adjust `DB_USERNAME`, `DB_PASSWORD`, and `DB_HOST` for your environment.

## Migrations

All migrations live in `database/migrations` and are compatible with PostgreSQL. Run:

```bash
php artisan migrate
```

Fresh database with baseline seed data:

```bash
php artisan migrate:fresh --seed
```

Check migration status:

```bash
php artisan migrate:status
```

Rollback the last batch:

```bash
php artisan migrate:rollback
```

## Seeders

`DatabaseSeeder` runs the baseline seeders and then the idempotent demo seeders:

1. `RoleSeeder` — creates `Manager`, `Blogger`, `User`, and `Super Admin` roles in an order compatible with legacy numeric role IDs.
2. `SiteSettingSeeder` — inserts the default site settings row.
3. `AboutUsSeeder` — inserts baseline about page content.
4. `TeamCategorySeeder` — inserts team member categories.
5. `DemoLocationSeeder` — provinces, districts, and municipalities across Nepal.
6. `DemoPropertyTaxonomySeeder` — property features, categories, subcategories, pivots, and sale/rent statuses.
7. `AdminLoginSeeder`, `ManagerLoginSeeder`, `UserLoginSeeder`, `BloggerLoginSeeder` — active demo login accounts for `Super Admin`, `Manager`, `User`, and `Blogger` (also available together via `DemoUserSeeder`).
8. `DemoTeamSeeder` — team designations and board/technical members.
9. `DemoPropertySeeder` — properties with features, galleries, addresses, floor plans, owner information, documents, and reviews.
10. `DemoBlogSeeder` — blog categories, tags, posts, tag pivots, and reviews.
11. `DemoContentSeeder` — FAQs, testimonials, sponsors, pricing plans, policies, terms, newsletters, and enriched site settings/about-us content.
12. `DemoEngagementSeeder` — contact messages, subscribers, favourites, manager requests, and property requests.

See [Demo Data and Accounts](demo-data.md) for demo credentials, seeded content details, and idempotency behavior.

## PostgreSQL Compatibility Notes

- Schema definitions use Laravel schema builder types and avoid MySQL-only syntax.
- JSON payloads stored in text columns are decoded and re-encoded by services using `json_encode` / `json_decode`.
- Boolean columns are handled as booleans/status integers consistently through services and scopes.
- Foreign key constraints are enforced in tests and on PostgreSQL; service code guards against null/missing related models.
- `php artisan migrate:fresh --seed` is the canonical verification command after schema or seeder changes.

## Test Database

`phpunit.xml` overrides the database connection for tests:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
<env name="CACHE_STORE" value="array"/>
<env name="SESSION_DRIVER" value="array"/>
<env name="MAIL_MAILER" value="array"/>
<env name="QUEUE_CONNECTION" value="sync"/>
```

Feature tests use `RefreshDatabase` through `tests/Pest.php`, so each test gets a fresh migrated SQLite database.
