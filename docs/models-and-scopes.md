# Models and Query Scopes

Eloquent models remain in `app/`. Reusable query scopes replace repeated controller/service query fragments and keep filtering readable.

## Shared Trait

`app/Traits/HasActiveStatus.php` provides:

- `scopeActive($query)` — active rows (`status = true`).
- `scopeInactive($query)` — inactive rows (`status = false`).
- `scopeLatestFirst($query)` — newest first.

Used by models with boolean-style `status` columns, such as FAQ/testimonial/site-content style records.

## Property Scopes

`app/Property.php` includes scopes for:

- Verification: `verified`, `pendingVerification`, `unverified`.
- Featured status: `featured`, `pendingFeature`, `unfeatured`.
- Taxonomy: `bySaleStatus`, `byCategory`, `bySubCategory`.
- Property details: `withBedrooms`, `withBathrooms`, `withFeatures`.
- Ranges: `priceBetween`, `areaBetween`.
- Location: `inMunicipality`.
- Search/title: `search`, `titleLike`.
- Ownership/manager state: `ownedBy`, `managedBy`, `hasManager`, `withoutManager`.
- Trending/recency: `trending`, `latestFirst`.

`PropertyListingController` uses these scopes for public featured/new/trending/category/subcategory/status listings.

## User Scopes

`app/User.php` includes scopes/helpers for:

- Active/inactive users.
- Users by role name: `managers()`, `superAdmins()`, etc. using `User::role('Manager')` style names instead of numeric IDs.
- Pending manager requests based on `manager_status = pending`.
- Relationship helpers for properties, favourites, blog reviews, notifications, and roles.

## ManagerRequest Scopes

`app/ManagerRequest.php` includes:

- `incomplete`, `completed`.
- `ofType($type)` accepting enum or legacy value.
- `forProperty`, `forUser`, `forManager`.

## Blog, Newsletter, Subscriber Scopes

- `Blog`: `published`, `draft`, `byCategory`, `search`, `latestFirst`.
- `BlogCategory`, `BlogTag`: active/inactive and search helpers as applicable.
- `NewsLetter`: `published`, `draft`.
- `Subscriber`: active/inactive.
- `Faq`, `Testimonial`, `ManagerRequest`, and other status-driven models use active/completed scopes where relevant.

## Legacy Compatibility

- Scopes filter on the same raw database values expected by legacy code and fixtures.
- Enum values are passed as `->value` or accepted strings/ints when scopes are called from legacy controllers/services.
- Do not add enum casts to attributes compared as strings in Blade/legacy queries (`verify_status`, `feature_status`, `manager_status`, `isPublished`, etc.).
