# Legacy Behavior and Upgrade Decisions

The upgrade from Laravel 5.8 to Laravel 13 was done as a direct re-platform while preserving externally observable behavior. This document records important compatibility decisions, intentional quirks, and bug fixes.

## Major Upgrade Decisions

- **Direct Laravel 13 upgrade** rather than sequential migrations through each intermediate Laravel version.
- **PHP `^8.3`** is required.
- **PostgreSQL** is the default and supported database.
- **`laravel/ui` ^4.6.4** added because Laravel 13 removed legacy `Auth::routes()` and auth traits.
- **Routes, middleware, commands, and schedule** are configured in `bootstrap/app.php`.
  - Web route namespace: `App\Http\Controllers`
  - API prefix `/api` and namespace: `App\Http\Controllers\Api\V1`
- **Role names instead of numeric role IDs** throughout services, middleware, and new code.
- **Service layer** owns business logic. Legacy API repositories were deleted.
- **Report repository** is the only repository layer.
- **PHP Enums** centralize status/type values but are not cast as enum objects onto attributes compared as strings in Blade/legacy queries.
- **Form Requests** replace inline controller validation.
- **Model query scopes** replace repeated filtering query fragments.
- **Tailwind CSS 4 + Vite 8** replace Bootstrap and Laravel Mix/webpack for frontend assets.
- **Pest** is the test framework and **Laravel Pint** is the code formatter.

## Preserved API Contracts

- `sendResponse(...)` returns HTTP 200 JSON with the legacy `error` / `message` / `code` shape.
- API validation failures preserve HTTP 200 JSON:

  ```json
  {
    "error": true,
    "code": 404,
    "errors": { "...": ["..."] },
    "message": "..."
  }
  ```

- Resource responses from fresh models are forced to HTTP 200; Laravel's default 201 response for newly created models is suppressed for legacy compatibility.
- Protected API routes use the legacy personal API token guard on `users.api_token`.
- Login accepts either email or phone.
- API login for an inactive account returns the legacy verification message.

## Preserved Web Behavior

- Legacy web validation redirects back with errors, old input, and controller-specific flash keys.
- `HandlesLegacyValidation` preserves keys including:
  - `tabName` (`general-id`, `more-info-id`, `floor-plan-id`, `document-id`, `manager_nav`, etc.)
  - `oldFields`
  - `review`
  - `request`
  - `phone`
- Frontend forms keep legacy success/danger flash messages and redirect behavior.
- Admin routes remain protected by `auth` + `role:Super Admin`.
- Legacy role seeder ordering mirrors old numeric role IDs: `Manager`, `Blogger`, `User`, `Super Admin`.

## Verification and Featuring Semantics

These differences are intentional and covered by tests:

- API-created/updated properties are forced to `verify_status = verified`.
- Web owner property create/update keep the property verified.
- Frontend information, floor, document, and review-related flows mark the property pending via services (`PropertyService`, `PropertyVerificationService`) as the legacy application did.
- Property detail increments `view_count`.
- Verification requests notify admins.
- Featured/verification toggles set legacy timestamps/statuses as expected by existing views.

## Search Semantics

- `PropertyService::homeSearch()` and `advanceSearch()` preserve legacy range behavior: price/area ranges apply only when both minimum and maximum values are present in the legacy code paths.
- `advanceSearch()` preserves the legacy quirk where the default sort branch applies `verified()`, while explicit sort options use the legacy alternate query.
- `PropertyListingController` uses model scopes (`verified`, `featured`, `trending`, `byCategory`, `bySubCategory`, `bySaleStatus`, `latestFirst`).

## Manager Request Semantics

- Web manager requests do not require an already verified property (legacy behavior).
- API manager requests require the property to be verified.
- Manager lookup uses the `Manager` role name and email.
- Already-assigned manager guards, delete/completion/reopen behavior, and missing property-information guards are implemented in `ManagerRequestService`.

## User and Auth Semantics

- Web login requires an active account (`status = 1`).
- Web registration creates an inactive account with a confirmation token.
- Confirmation activates the user and clears the token.
- Social users are created in `User` role; existing email/provider users are reused.
- Social links are normalized to valid URLs by `UserService`.
- Admin user create/update uses role names.
- Manager assignment uses the `Manager` role.

## Intentional Compatibility Names and Shapes

- Notification class spelling `ContactMessageNotificaiton` is intentionally preserved for compatibility.
- Legacy response helper `sendResponse` remains available.
- Existing Blade views and legacy attribute comparisons were not refactored to enum objects.
- Legacy request param names in web forms are preserved through Form Request mapping/validation.

## Legacy Bugs Fixed During Upgrade

- `BlogTag::blogs()` pivot/columns corrected.
- Removed null dereference in legacy `PropertyRepository` by moving logic to `PropertyService`.
- Removed `UserRepository` `$notifyUser` bug.
- Manager role queries use `User::role('Manager')` instead of numeric IDs.
- `PropertyService::getPropertyDetail` handles missing properties cleanly.
- Fixed `UserResource` typo `manaer_status` to `manager_status`.
- Document column deletion uses an allow-list of valid document columns.
- Null guards added across `NotificationService`, `PropertyService`, `PropertyVerificationService`, resources, and blog deletion of related reviews.
- `PropertyMoreInformation` relationships use `withDefault()`; code checks `exists` before using related models.
- API resource date formatting is null-safe.
- `PropertyAddress`/taxonomy deletion satisfies PostgreSQL foreign keys.

## Frontend Asset Compatibility

The Vite/Tailwind migration keeps legacy Bootstrap-style Blade markup and jQuery plugin behavior working without loading Bootstrap core CSS/JS:

- **No Bootstrap core includes**: layouts load compiled Tailwind CSS and Vite JS entries via `@vite(...)`; legacy `bootstrap.min.css`, `bootstrap.bundle.min.js`, Popper, and Mix/webpack outputs were removed.
- **Compatibility CSS**: `resources/css/compat.css`, `grid-compat.css`, `admin-overrides.css`, `datatables-compat.css`, and extracted legacy themes (`resources/css/legacy/*`) preserve Bootstrap 4 utilities/components, the admin theme's sizing/palette, responsive grid behavior, modals, tabs, forms, tables, cards, alerts, badges, and DataTables styling. Unlayered compatibility rules override Tailwind's layered preflight/utilities for legacy selectors.
- **jQuery UI shim**: `resources/js/legacy-ui.js` implements the Bootstrap jQuery plugin API (`modal`, `dropdown`, `tab`, `collapse`, `tooltip`, `popover`, `carousel`, `scrollspy`, `alert`) plus delegated `data-toggle`, `data-dismiss`, and `data-slide` behavior. It is installed by `resources/js/{app,frontend,admin}.js` and marks plugin methods so feature detection works.
- **Preserved plugin integration**: `bootstrap-select`, DataTables (Bootstrap 4 integration), Select2, SweetAlert2, and Summernote-bs4 keep working against the shim and compatibility CSS. Inline and vendor scripts that call jQuery plugins during parse time are wrapped in DOM-ready callbacks so deferred Vite modules initialize first.
- **Asset build**: `npm run build` (or the Docker `assets` stage) writes hashed bundles and `manifest.json` to `public/build`. `public/build`, `node_modules`, and the old Mix artifacts are gitignored/generated rather than runtime source; there is no `webpack.mix.js`.

## Remaining Notes

- `UpdateProfileNotificationCommand` remains registered and scheduled weekly.
- `PropertyListingController::getSingleProperty` still increments `view_count` and builds the featured gallery item following legacy behavior.
- The unauthenticated `UserManager` middleware redirect historically references `fe.login`; avoid changing route names used by legacy redirects.
- The default test environment uses SQLite in memory; production verification should still run `php artisan migrate:fresh --seed` against PostgreSQL.
