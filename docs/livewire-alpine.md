# Livewire and Alpine Migration

The project uses Livewire for async server-driven UI and Alpine.js for client-side UI behaviour. jQuery stays only for existing jQuery plugins.

## Where Alpine replaces jQuery

Use Alpine.js for app UI logic that used to be inline jQuery:

- Click handlers and small interactions (toggles, dropdowns, badges).
- Sending requests for UI actions (for example notification mark-as-read uses Alpine with `fetch()`).
- Reading and syncing values when a jQuery plugin lives inside a Livewire component (for example Select2 syncs into `$wire`).

Alpine ships with Livewire, so no separate Alpine package is loaded.

## Where jQuery stays

Keep jQuery for the existing plugins that depend on it:

- DataTables (admin tables other than the Livewire property table).
- Select2 (initialized from Alpine inside Livewire views).
- Summernote, SweetAlert, Magnific Popup, Owl Carousel, ionRangeSlider, lightcase, and the legacy admin theme scripts.
- `resources/js/legacy-ui.js`, which keeps the old Bootstrap-style jQuery plugin API working.

Do not add new `$.ajax` calls. Use Livewire actions or `wire:model.live` for server requests. Use Alpine `fetch()` only for small UI-only requests.

## Migrated in this pass

- `App\Livewire\PropertySearch` (`resources/views/livewire/property-search.blade.php`) replaces the frontend advance-search jQuery AJAX. Filters, sort, price/area ranges, and feature checkboxes update results asynchronously with debounced model updates.
- `App\Livewire\Admin\PropertyTable` (`resources/views/livewire/admin/property-table.blade.php`) provides async admin property search, pagination, and delete with `wire:confirm`.
- Notification mark-as-read uses `resources/js/notifications.js` (Alpine + `fetch()`), replacing the inline `$.ajax` scripts in the admin and frontend layouts.
- `resources/js/app-ui.js` registers an Alpine `appUI` component on the layout `<body>`. It handles the remaining small UI requests with `fetch()`: province/district/municipal selects, image and document previews, stored image/document delete, dynamic field add/remove, role/floor/manager inline edit loading, change-password check, EMI result, favourite toggle, and registration terms checkbox.
- Inline edit loading runs only on pages whose target has `data-alpine-edit`. Other admin pages keep their existing behaviour.
- `@livewireStyles` and `@livewireScripts` are added to the admin and frontend layouts.

## Remaining jQuery AJAX

No app view calls `$.ajax` now. jQuery remains only for plugins and plugin-driven flows such as validation, Select2, Summernote, DataTables, Bootstrap tabs, and maps.
