# Form Requests and Validation

Inline `$request->validate(...)` calls were removed from controllers in favor of Form Requests.

## Request Locations

| Area | Location | Base/Behavior |
| --- | --- | --- |
| API | `app/Http/Requests/Api/V1` | Extends `ApiFormRequest` |
| Admin | `app/Http/Requests/Admin` | Standard Laravel validation |
| Frontend | `app/Http/Requests/Frontend` | Standard validation, optionally `HandlesLegacyValidation` |
| Legacy auth | `app/Http/Requests/Auth` | Used by default Laravel auth controllers |
| Shared trait | `app/Http/Requests/Concerns/HandlesLegacyValidation.php` | Preserves legacy redirect/flash behavior |

## API Validation Envelope

`ApiFormRequest` preserves the legacy mobile API contract. Validation failures return **HTTP 200** with:

```json
{
  "error": true,
  "code": 404,
  "errors": {
    "field": ["Message."]
  },
  "message": "First validation message."
}
```

This is intentionally different from default Laravel 422 JSON validation responses and is required for existing API clients.

```php
abstract class ApiFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'error' => true,
            'code' => 404,
            'errors' => $validator->errors(),
            'message' => $validator->errors()->first(),
        ]));
    }
}
```

Controllers call `$request->validated()` and pass clean data to services.

## Web Legacy Validation Behavior

`HandlesLegacyValidation` overrides `failedValidation()` to preserve legacy web behavior:

1. Redirect back.
2. Flash validation errors (`withErrors`).
3. Flash old input (`withInput`).
4. Flash controller-request-specific keys from `legacyFlash()`.

Example:

```php
class PropertyReviewRequest extends FormRequest
{
    use HandlesLegacyValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_message' => 'required',
            'rating' => 'nullable',
        ];
    }

    protected function legacyFlash(): array
    {
        return ['review' => 'review'];
    }
}
```

Legacy flash keys preserved by the application include:

- `tabName` values such as `general-id`, `more-info-id`, `floor-plan-id`, `document-id`, `manager_nav`
- `oldFields` for filtered property additional features
- `review`
- `request`
- `phone`

Default Laravel web auth validation still uses standard redirect + errors + old input behavior.

## Validation Rules

Rules stay close to legacy behavior. Examples:

- API login accepts email or phone plus password (`required_without`).
- API property create requires title, category, subcategory, sale status, price, area, address, location, and featured image.
- API property update additionally requires an existing `property_id`.
- API contact form requires name, email, subject, phone, message.
- Frontend property store/update validate image uploads and required owner/location fields.
- Frontend document request requires at least one document file and validates file type/size.

## Guidelines for New Fields

1. Create or update a Form Request in the appropriate area.
2. For API requests, extend `ApiFormRequest`.
3. For frontend requests needing legacy flash keys, use `HandlesLegacyValidation` and implement `legacyFlash()`.
4. Add rules without embedding persistence logic.
5. Add Pest feature tests for both valid and invalid payloads.
