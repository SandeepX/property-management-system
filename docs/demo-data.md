# Demo Data

`DatabaseSeeder` seeds the baseline application records and a complete set of realistic demo data for local development, reviews, and Docker evaluation. Every demo seeder is idempotent, so running `db:seed` again (including on container restart) does not duplicate rows or overwrite values that an administrator has already customised.

## Demo Accounts

All demo accounts use the password `password123`. They are intended for local/demo use only; do not keep these credentials in a production deployment.

Each role has a dedicated, idempotent login seeder: `AdminLoginSeeder` (Super Admin), `ManagerLoginSeeder`, `UserLoginSeeder` (owner accounts), and `BloggerLoginSeeder`. `DemoUserSeeder` remains available as a convenience wrapper that runs all four. Existing accounts keep administrator-edited details and passwords; running the seeders again only adds missing accounts and assigns missing roles.

| Role | Seeder | Name | Email | Password |
| --- | --- | --- | --- | --- |
| `Super Admin` | `AdminLoginSeeder` | Incognito Admin | `admin@incognito.test` | `password123` |
| `Manager` | `ManagerLoginSeeder` | Aarav Sharma | `manager@incognito.test` | `password123` |
| `Manager` | `ManagerLoginSeeder` | Sita Gurung | `manager2@incognito.test` | `password123` |
| `User` | `UserLoginSeeder` | Ramesh Adhikari | `user@incognito.test` | `password123` |
| `User` | `UserLoginSeeder` | Maya Thapa | `user2@incognito.test` | `password123` |
| `Blogger` | `BloggerLoginSeeder` | Nisha Karki | `blogger@incognito.test` | `password123` |

All accounts are active and email-verified, with phone, mobile, address, profile image, province/district/municipality, and social links populated. Manager accounts have `manager_status = yes`; owner accounts have `manager_status = no`.

### What Each Demo Login Shows

Web login keeps the legacy redirect to `/`. Use the account dropdown in the header to reach role-specific areas:

- **Super Admin (`admin@incognito.test`)** — account dropdown includes **Admin Dashboard** (`/admin`) and the login can also go directly to `/admin`. The dashboard is driven by real seeded data: 11 properties, 9 verified, 1 pending verification, 4 featured, 6 users, 2 managers, 4 contact messages, 4 subscribers, latest properties with thumbnails, pending action queues, latest manager requests, latest contact messages, latest users, and latest property enquiries. `/admin/notifications` has 6 admin notifications (3 unread).
- **Owner (`user@incognito.test`)** — account dropdown/My Properties (`/property`) lists 6 owned properties (`INC-1001`, `1003`, `1005`, `1007`, `1009`, `1011`) with verification/featured badges and enquiry links; `/favourite-properties` has 3 favourites; `/property/managers` shows manager assignments; `/property/requests/{slug}` shows seeded buyer enquiries; `/notifications` has 6 notifications (3 unread); `/profile` is fully populated.
- **Second owner (`user2@incognito.test`)** — 5 owned properties, 3 favourites, 2 buyer enquiries, and 4 notifications (2 unread).
- **Manager (`manager@incognito.test`)** — account dropdown includes **Managed Properties** (`/managed/properties`); also has user-area property/manager pages and notifications.
- **Manager (`manager2@incognito.test`)** — manages additional assigned properties and has a seeded notification.
- **Blogger (`blogger@incognito.test`)** — active profile; admin/blog moderation remains restricted to `Super Admin`.

The `/notifications` bell in the header displays unread counts, and both admin and owner notification pages show a mix of read and unread seeded notifications.

## Seeded Content

| Seeder | Tables populated | Demo data |
| --- | --- | --- |
| `DemoLocationSeeder` | `provinces`, `districts`, `municipals` | 4 provinces, 6 districts, and 7 municipalities across Nepal |
| `DemoPropertyTaxonomySeeder` | `property_features`, `property_categories`, `property_sub_categories`, `category_subcategory`, `property_statuses` | 8 features, 3 categories, 7 subcategories with pivot links, and `For Sale` / `For Rent` statuses |
| `AdminLoginSeeder` | `users`, `model_has_roles` | Super Admin login (`admin@incognito.test`) |
| `ManagerLoginSeeder` | `users`, `model_has_roles` | Two Manager logins (`manager@incognito.test`, `manager2@incognito.test`) |
| `UserLoginSeeder` | `users`, `model_has_roles` | Two owner (User role) logins (`user@incognito.test`, `user2@incognito.test`) |
| `BloggerLoginSeeder` | `users`, `model_has_roles` | Blogger login (`blogger@incognito.test`) |
| `DemoTeamSeeder` | `team_designations`, `team_members` | 6 designations and 6 active board/technical team members |
| `DemoPropertySeeder` | `properties`, `property_propertyfeature`, `property_galleries`, `property_addresses`, `property_floor_plans`, `property_more_information`, `property_documents`, `property_reviews` | 11 properties covering residential, commercial, and land categories; 9 verified, 1 pending verification, and 1 unverified; 4 featured; galleries, addresses, floors, owner details, documents, feature pivots, and reviews |
| `DemoBlogSeeder` | `blog_categories`, `blog_tags`, `blogs`, `blogs-tags`, `blog_reviews` | 4 categories, 6 tags, 6 posts (5 published, 1 draft), tag pivots, and 6 reviews |
| `DemoContentSeeder` | `faqs`, `testimonials`, `sponsers`, `pricing_plans`, `privacy_policies`, `term_conditions`, `news_letters`, `site_settings`, `about_us` | 5 FAQs, 4 testimonials, 3 sponsors, 3 plans (`basic`, `advance`, `premium`), 3 privacy sections, 3 terms sections, 3 newsletter issues, and enriched site settings/about-us content |
| `DemoEngagementSeeder` | `contact_messages`, `subscribers`, `user_fav_properties`, `manager_requests`, `property_requests` | 4 contact messages, 4 subscribers (3 active, 1 pending), 6 favourites, 4 manager requests, and 5 property requests |
| `DemoNotificationSeeder` | `notifications` | 19 database notifications across admin, owner, and manager accounts (10 unread, 9 read) with deterministic UUIDs |

Demo property slugs:

- `lakeside-modern-villa`
- `baneshwor-family-apartment`
- `pokhara-view-bungalow`
- `thamel-commercial-complex`
- `lalitpur-garden-house`
- `butwal-corner-shop`
- `bhaktapur-residential-plot`
- `biratnagar-commercial-plot`
- `baluwatar-luxury-apartment`
- `chabahil-duplex-house` (pending verification)
- `kirtipur-hillside-land` (unverified)

All demo images reference existing files in `public/common/images`. Demo user, team, testimonial, and default avatar photos are locally stored AI-generated portraits (`ai-user-*.jpg`, `ai-team-*.jpg`, `default-user.png`); all legacy person/team images were removed, and the public guest avatar uses the same AI default portrait. The featured property photos for Baneshwor Family Apartment and Pokhara View Bungalow are locally stored AI-generated real-estate images (`incognito-property-baneshwor-apartment.jpg`, `incognito-property-pokhara-bungalow.jpg`), and seeded property documents use custom-drawn Incognito demo artwork (`incognito-document-lal-purja.jpg`, `incognito-document-ghar-naksa.jpg`, `incognito-document-tax-receipt.jpg`). The site logo, favicon, partner logos, Open Graph image, dashboard cover, news/blog images, and admin login artwork are custom Incognito assets. The public logo/favicon are stored in `site_settings` as cache-busted Incognito filenames (`incognito-logo.png`, `incognito-favicon.png`, in `public/common/images`), with admin copies at `backend/assets/images/incognito-logo*.png` and dashboard cover art at `frontend/img/incognito-dashboard-cover.jpg`; existing databases and Docker volumes are upgraded to these filenames automatically on startup. Legacy marketplace/template uploads, App Store/Google Play badges, stock people photos, and unused template stock images were removed; remaining backgrounds that used template stock art now use Incognito brand gradients or custom Incognito artwork (`frontend/img/slider/incognito-banner-find.png`, `frontend/img/slider/incognito-banner-verified.png`, `frontend/img/slider/incognito-banner-list.png`, `frontend/img/incognito-breadcrumb.jpg`, `frontend/img/contact.jpg`, `backend/assets/images/login-image.jpg`).

Seeded property and blog images were resized to web-friendly base dimensions (maximum 1600×1200), and every seeded property image has properly cropped `small/` (150×100) and `medium/` (360×240) variants for cards and sidebars. Frontend CSS applies `object-fit: cover` to property thumbnails, cards, avatars, blog cards, and team photos so images keep their aspect ratio in responsive layouts. The FAQ and blog sidebar **Recent Properties** lists use the shared `frontend/pages/partials/recent-properties.blade.php` partial, query only active and verified properties ordered by newest first, and format dates and rupee prices consistently; the footer includes FAQ, Terms & Conditions, Privacy Policy, and labeled Facebook/Twitter/LinkedIn/Instagram links alongside the contact details and location. The site settings `map_location` value is clean HTML with an address and OpenStreetMap link rather than a third-party iframe. When upgrading an existing seeded database, the demo seeders detect the old legacy image filenames (users, team members, properties, galleries, floor plans, documents, and notifications) and replace them with the corresponding AI-generated or custom Incognito demo images without duplicating records.

## Baseline Enrichment

The original baseline seeders still run first:

1. `RoleSeeder` creates `Manager`, `Blogger`, `User`, and `Super Admin`.
2. `SiteSettingSeeder` ensures a `site_settings` row exists.
3. `AboutUsSeeder` ensures an `about_us` row exists.
4. `TeamCategorySeeder` ensures the `board-members` and `technical-members` team categories exist.

`DemoContentSeeder` then fills blank settings/about-us fields with Incognito demo content. Existing non-empty values are kept, except for the known legacy placeholders (`Real Estate`, `real estate`, and `About Us` title), which are replaced with Incognito demo values. This preserves administrator edits while still upgrading a baseline-only database.

## Running the Seeders

Fresh database (recommended when resetting local data):

```bash
php artisan migrate:fresh --seed --force
```

Existing database (safe to repeat):

```bash
php artisan db:seed --force
```

Inside Docker Compose:

```bash
docker compose exec app php artisan migrate:fresh --seed --force
# or seed the existing database without dropping tables
docker compose exec app php artisan db:seed --force
```

Docker's entrypoint runs `php artisan db:seed --force` on every `app` container start, so a rebuild or restart automatically adds missing demo records without duplicating existing ones.

Seed an individual role login account (each role login seeder creates missing demo locations and roles if needed):

```bash
php artisan db:seed --class=AdminLoginSeeder --force
php artisan db:seed --class=ManagerLoginSeeder --force
php artisan db:seed --class=UserLoginSeeder --force
php artisan db:seed --class=BloggerLoginSeeder --force
```

Seed all role login accounts at once with `DemoUserSeeder`:

```bash
php artisan db:seed --class=DemoUserSeeder --force
```

To run another individual demo seeder after its dependencies exist:

```bash
php artisan db:seed --class=DemoPropertySeeder --force
```

## Idempotency and Tests

- Seeders resolve existing rows by natural keys (email, slug, title, province/district/municipality name, etc.) and reuse their IDs.
- Role login seeders (`AdminLoginSeeder`, `ManagerLoginSeeder`, `UserLoginSeeder`, `BloggerLoginSeeder`) are idempotent, preserve existing password/profile edits, and attach canonical roles without duplicate role assignments.
- Pivot tables use composite-key lookups or `insertOrIgnore`.
- Running `php artisan db:seed --force` repeatedly keeps every seeded table count unchanged.
- The Pest test suite uses its own in-memory SQLite database and does **not** run `DatabaseSeeder`; demo data does not affect test fixtures.
