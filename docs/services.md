# Service Layer

Business logic lives in `app/Services`. Controllers should call services rather than embedding multi-step workflows, notification logic, or persistence details.

## Services

### `AuthService`

Handles API and web authentication and registration workflows.

- `login(array $data)` — API login by email or phone, active-user check, API token issuance.
- `registerUser(array $data)` — API registration with pending status and confirmation email.
- `providerLogin(array $data)` — social/provider login or account creation for the API.
- `registerAdminUser(array $data)` — legacy default auth registration helper.
- `attemptWebLogin(array $data, bool $remember = false)` — session login restricted to active users.
- `logoutWeb()` — clears the web session.
- `logout()` — clears the user's API token and guards.
- `registerFrontend(array $data)` — public web registration.
- `confirmRegistration($userId, $token)` — verifies a web registration token, activates the user, and sends notifications.
- `findOrCreateSocialUser($providerUser, string $provider)` — web social login lookup/creation.
- `generateApiToken()` — generates a unique API token.

### `UserService`

- API profile/contact/password/social-link updates.
- User property, manager, favourite-property, and notification queries.
- Request-to-be-manager workflow.
- Frontend profile, social-link, password, and contact updates.
- Admin user creation/update/deletion/profile helpers.
- Manager assignment and role-name checks.
- Normalizes names, addresses, titles, and social URLs.

### `PropertyService`

The main property workflow service.

- Public/API reads: `getAllProperties`, `getDashboardProperties`, `getPropertyDetail`, `filterProperties`, `getPropertyDetails`.
- API property create/update: `saveApiProperty`.
- API reviews: `getUserRating`, `rateProperty`.
- API floors, documents, information updates, and property requests.
- Public search helpers: `homeSearch`, `navSearch`, `advanceSearch`.
- Frontend property CRUD, images, floors, documents, information, reviews, and requests.
- Admin property CRUD, information, floors, and gallery helpers.
- Legacy-compatible EMI calculation: `calculateEmi`.
- Ownership/manager checks: `canManageProperty`.
- Pagination/dashboard helpers: `userProperties`, `managedPropertiesFor`, `managerDashboard`.

Legacy semantics intentionally preserved:

- API property create/update forces `verify_status = verified`.
- Web owner store/update keeps the property verified.
- Frontend information, floor, document, and review flows mark the property pending where legacy behavior did so.
- Search range filters apply only when both min and max are provided where legacy behavior required that.
- Advanced search preserves the legacy quirk where the default branch filters verified properties, while explicit sort options use the legacy alternate query behavior.

### `PropertyVerificationService`

- Checks whether a user can manage a property (`userCanManage`).
- Owner/manager verification requests and admin notifications.
- Featured request workflow.
- Admin verification/featured toggles.

### `ManagerRequestService`

- API create/update/delete manager request workflows.
- Web manager request workflows (including the legacy rule that web requests do not require an already verified property).
- Manager lookup by `Manager` role name and email.
- Request completion/reopening, property manager assignment updates, and admin notifications.
- Guards for missing property information and already-assigned managers.

### `NotificationService`

Centralizes mail, database notifications, and push payload helpers.

- Registration confirmation, welcome email, subscriber confirmation.
- Admin notifications for new users, manager requests, manager-role requests, contact messages, property verification, and featuring.
- User property-status, manager-request-completed, and manager-assignment notifications.
- Null guards prevent notification failures when related users/property information are missing.

### `ContactMessageService`

- Stores contact messages and notifies admins.

### `SubscriberService`

- Subscribe/confirm/unsubscribe lifecycle.
- Replaces inactive duplicate subscriber rows with a fresh token.
- Returns `subscribed`, `already`, or confirmation failure states consistent with legacy controller behavior.

### `BlogService`

- Blog category, tag, post, image, and review CRUD.
- Slug generation, sanitization, pivot syncing, and deletion of related blog reviews before deleting a blog.
- Tag/category relationships preserve legacy pivot/column behavior.

### `NewsletterService`

- Newsletter create/update, publish, queued delivery to active subscribers, and deletion.

### `PropertyTaxonomyService`

- Property category, subcategory, status, and feature CRUD.
- Nulls property references before deleting taxonomy rows to satisfy foreign keys.

### `SiteContentService`

- About page content and image updates/deletes.
- FAQs.
- Testimonials.
- Sponsors.
- Pricing plans.
- Privacy policies and terms/conditions.
- Site settings.

### `TeamService`

- Team designations and team members CRUD, including image updates/deletes.

### `SiteHelperService`

- API responses for about, terms, privacy policy, and FAQs.

### `AddressService`

- Province, district, and municipality lookup API.

## Design Rules

- Services accept validated arrays or domain models/users.
- Services throw or return legacy-compatible response envelopes where controllers historically depended on them.
- Role checks use names (`Manager`, `Super Admin`, `User`, `Blogger`).
- Status/type values use enums internally and legacy string/integer values at persistence/response boundaries.
- Controllers should stay small and delegate business logic to these services.
