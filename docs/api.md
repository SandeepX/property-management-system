# API Reference

All API routes are prefixed with `/api` and resolve controllers from `App\Http\Controllers\Api\V1` (configured in `bootstrap/app.php`).

## Response Conventions

Legacy API shapes are preserved:

- Successful helper responses use HTTP 200 with `error`, `message`, and `code`.
- Resource responses include `error: false`, `code: 200` and HTTP 200. Fresh model resources are explicitly forced to HTTP 200 instead of Laravel's default 201.
- Validation failures return HTTP 200 with `error: true`, `code: 404`, `errors`, and `message`.
- Business failures typically return HTTP 200 with `error: true` and an appropriate legacy `code` (often 404).
- Protected routes use the legacy API token guard (`users.api_token`) via `auth:api`. Missing/invalid tokens return HTTP 401 JSON.

## Public Endpoints

| Method | Path | Description |
| --- | --- | --- |
| `POST` | `/api/login` | Login with email or phone + password; returns `UserResource` with API token |
| `POST` | `/api/register` | Register API user; creates inactive user and sends verification email |
| `POST` | `/api/provider` | Social/provider login or account creation |
| `GET` | `/api/address` | Province/district/municipality details |
| `GET` | `/api/address/municipality` | Municipality lookup |
| `GET` | `/api/dashboard` | Featured/new/trending property groups |
| `GET` | `/api/properties` | Verified properties collection |
| `GET` | `/api/property/{property_id}` | Property detail by ID or slug, related properties, reviews; increments `view_count` |
| `POST` | `/api/filter` | Filter verified properties by status/type/rooms/price/area/location/features/search |
| `GET` | `/api/propertydetail` | Property feature, status, and category metadata |
| `GET` | `/api/aboutus` | About page content |
| `GET` | `/api/termsandcondition` | Terms and conditions |
| `GET` | `/api/privacypolicy` | Privacy policy |
| `POST` | `/api/contactus` | Store contact message and notify admins |
| `GET` | `/api/faq` | Published FAQs |
| `POST` | `/api/forgetpassword` | Send password reset link |

## Authenticated Endpoints (`Authorization: Bearer <api_token>`)

| Method | Path | Description |
| --- | --- | --- |
| `GET` | `/api/notifications` | User notifications |
| `GET` | `/api/logout` | Revoke current API token |
| `GET` | `/api/user` | Authenticated user profile |
| `GET` | `/api/user/manager_request` | Send request to become a `Manager` |
| `PUT/PATCH` | `/api/user` | Update user profile |
| `PUT/PATCH` | `/api/user/contact` | Update phone/contact |
| `PUT/PATCH` | `/api/user/social` | Update social links |
| `POST` | `/api/user/updatepassword` | Change password |
| `GET` | `/api/user/properties` | User-owned properties |
| `POST` | `/api/property` | Create property (`StorePropertyRequest`) |
| `PUT/PATCH` | `/api/property` | Update property (`UpdatePropertyRequest`) |
| `GET` | `/api/property/documents/{property_id}` | Property documents |
| `POST` | `/api/property/documents` | Upload property documents |
| `GET` | `/api/property/rate/{property_id}` | User rating for property |
| `POST` | `/api/property/rate` | Rate property |
| `DELETE` | `/api/property/image/{image_id}` | Delete gallery image |
| `PUT/PATCH` | `/api/property/moreinfo` | Update property information; marks property pending |
| `GET` | `/api/property/floor/{property_id}/{floor_id}` | Get floor |
| `POST` | `/api/property/floor` | Add floor |
| `PUT/PATCH` | `/api/property/floor` | Update floor |
| `DELETE` | `/api/property/floor/{property_id}/{floor_id}` | Delete floor |
| `POST` | `/api/user/requestmanager` | Request new manager |
| `DELETE` | `/api/user/requestmanager/{property_id}` | Request manager removal |
| `PUT/PATCH` | `/api/user/requestmanager` | Request manager change |
| `GET` | `/api/user/managers` | Managers with properties |
| `GET` | `/api/property/verify/{property_id}` | Request property verification |
| `GET` | `/api/property/feature/{property_id}` | Request property featuring |
| `POST` | `/api/property/requestus` | Guest/user property detail request |
| `GET` | `/api/property/requests/{property_id}` | Property detail requests |
| `GET` | `/api/user/propertieswithoutmanager` | Owned properties without manager |
| `GET` | `/api/manager/managedproperties` | Properties managed by current manager |
| `GET` | `/api/user/favourite` | Favourite properties |
| `GET` | `/api/likeunlike/{property_id}` | Toggle favourite |

## Authentication Flow

1. `POST /api/login` with email or phone + password.
2. Server validates active status, generates `api_token`, optionally stores `device_token`, and returns it in `data.api_token`.
3. Send `Authorization: Bearer <api_token>` on protected endpoints.
4. `GET /api/logout` clears the token; subsequent requests with the old token return 401.

## Property Write Behavior

- API create/update force `verify_status = verified` to match legacy API behavior.
- Update requires the authenticated user to be the property owner or assigned manager.
- Frontend/web flows intentionally use different verification semantics; see [Legacy Behavior](legacy-behavior.md).

## Example Validation Response

```http
HTTP/1.1 200 OK
Content-Type: application/json

{
  "error": true,
  "code": 404,
  "errors": {
    "password": ["The password field is required."]
  },
  "message": "The password field is required."
}
```
