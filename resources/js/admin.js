import { installLegacyUI } from './legacy-ui.js';
import { registerNotificationReader } from './notifications.js';
import { registerAppUI } from './app-ui.js';

// The admin layouts keep using the legacy jQuery plugins (Summernote,
// DataTables, Select2, SweetAlert and the dashboard scripts). Install the
// Bootstrap-compatible jQuery UI shim before the DOMContentLoaded handlers
// from those scripts execute.
installLegacyUI(window.jQuery);

// App UI behaviour (notifications) uses Alpine.js instead of jQuery AJAX.
registerNotificationReader();
registerAppUI();
