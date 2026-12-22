import { installLegacyUI } from './legacy-ui.js';

// The admin layouts keep using the legacy jQuery plugins (Summernote,
// DataTables, Select2, SweetAlert and the dashboard scripts). Install the
// Bootstrap-compatible jQuery UI shim before the DOMContentLoaded handlers
// from those scripts execute.
installLegacyUI(window.jQuery);
