# Report Repository

Reporting is the only repository concern in the application. API repositories from the legacy codebase were removed and replaced by services.

## Contract

`app/Repositories/Reports/Contracts/ReportRepositoryInterface.php`

```php
interface ReportRepositoryInterface
{
    public function overview(): array;
    public function propertyVerificationSummary(): array;
    public function propertyFeaturedSummary(): array;
    public function propertiesBySaleStatus(): Collection;
    public function propertiesByCategory(): Collection;
    public function propertiesBySubCategory(): Collection;
    public function usersByRole(): Collection;
    public function managerRequestsByType(): Collection;
    public function latestProperties(int $limit = 5): Collection;
    public function latestManagerRequests(int $limit = 5): Collection;
    public function latestContactMessages(int $limit = 5): Collection;
    public function latestUsers(int $limit = 5): Collection;
    public function latestPropertyRequests(int $limit = 5): Collection;
}
```

## Implementation

`app/Repositories/Reports/EloquentReportRepository.php` implements the contract with Eloquent aggregate queries.

`overview()` returns counts used by the admin reports page, including:

- `properties_total`
- `properties_verified`
- `properties_unverified`
- `properties_pending_verification`
- `properties_featured`
- `properties_pending_featured`
- `properties_unfeatured`
- `users_total`
- `managers_total`
- `manager_requests_total`
- `manager_requests_pending`
- `manager_requests_completed`
- `contact_messages_total`
- `subscribers_total`
- `subscribers_active`
- `blogs_total`
- `blogs_published`
- `blogs_draft`
- `property_requests_total`
- `favourites_total`

Grouped summaries provide breakdowns by verification status, featured status, sale status, category, subcategory, user role name, and manager request type. Latest lists return recent properties, manager requests, contact messages, users (with roles eager-loaded), and property enquiries (with their property).

## Binding

`RepositoryServiceProvider` binds the interface:

```php
$this->app->bind(
    ReportRepositoryInterface::class,
    EloquentReportRepository::class
);
```

## Admin Reports Page

- Route: `GET /admin/reports` — route name `admin.reports.index`
- Middleware: `auth` and `role:Super Admin`
- Controller: `App\Http\Controllers\Admin\ReportController@index`
- View: `resources/views/admin/pages/reports/index.blade.php`

The page renders overview cards plus grouped breakdown tables and latest activity lists.

## Admin Dashboard

- Route: `GET /admin` — route name `admin.dashboard`
- Middleware: `auth` and `role:Super Admin`
- Controller: `App\Http\Controllers\Admin\DashboardController@index`
- View: `resources/views/admin/pages/dashboard.blade.php`

The dashboard uses the same report repository for live counters, latest properties, latest manager requests, latest contact messages, latest users, and latest property enquiries. Pending verification, featured, manager, subscriber, and unread notification counts are shown in the Action Required panel. None of the dashboard values are hard-coded.

Tests cover:

- Container binding to `EloquentReportRepository`.
- Overview and grouped aggregate values.
- Latest list limits and model types.
- Super Admin access to the reports page and dashboard.
- Dashboard rendering of real database activity and pending action data.
- 403 responses for non-Super-Admin users.

## Adding New Reports

1. Add a method to `ReportRepositoryInterface`.
2. Implement it in `EloquentReportRepository` using query scopes where possible.
3. Pass the result through `ReportController` to the report view (or expose via a new admin route/API if needed).
4. Add Pest tests in `tests/Feature/Reports/ReportRepositoryTest.php` and, if UI changes, `tests/Feature/Admin/ReportsPageTest.php`.
