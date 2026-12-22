# Enums

PHP enums in `app/Enums` centralize legacy status and type values. They provide safe conversion helpers for labels, colors, boolean mapping, and model helpers.

## Important Rule

Legacy Blade views and queries compare many columns as raw strings or integers (`verified`, `pending`, `featured`, `yes`, `1`, etc.). For compatibility, these attributes are **not** cast to enum objects on the models.

Use enums in services, query scopes, validation, and new code; persist/return the legacy value using `->value` or helper methods.

## Enums

### `PropertyVerificationStatus`

Values: `verified`, `pending`, `unverified`

- `values(): array`
- `options(): array`
- `label(): string`
- `color(): string`

### `PropertyFeaturedStatus`

Values: `featured`, `pending`, `unfeatured`

- `values()`, `options()`, `label()`, `color()`

### `ActiveStatus`

Values: `0` (Inactive), `1` (Active)

- `values()`
- `fromBool(bool $value): self`
- `toBool(): bool`

Used by `HasActiveStatus` scopes/helpers where status columns use boolean-style integer values.

### `PublishStatus`

Values: `0` (Draft), `1` (Published)

- `values()`, `options()`
- `fromBool(bool $value): self`
- `toBool(): bool`

### `UserManagerStatus`

Values: `yes`, `pending`, `no`

- `values()`, `options()`, `label()`

### `ManagerRequestType`

Values: `create_manager`, `update_manager`, `delete_manager`

- `values()`, `options()`, `label()`, `message()`

## Model Enum Helpers

Models expose safe helpers that fall back when the raw attribute is missing or invalid:

- `Property::verificationStatus(): PropertyVerificationStatus` — falls back to `Unverified`.
- `Property::featuredStatus(): PropertyFeaturedStatus` — falls back to `Unfeatured`.
- `ManagerRequest::requestType(): ?ManagerRequestType` — returns `null` if the stored value is unknown.
- User/manager status helpers use `UserManagerStatus` and `ActiveStatus` where appropriate.

## Adding New Values

1. Add/update the enum case and helpers.
2. Add/update any model scope or helper that maps to the value.
3. Update Form Request validation rules if the field is user-supplied.
4. Add or update Pest tests in `tests/Unit/EnumsTest.php` or feature scope/service tests.
