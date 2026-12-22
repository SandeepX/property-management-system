import { installLegacyUI } from './legacy-ui.js';

// The legacy frontend views load jQuery and their own classic scripts before
// this deferred module. Installing the compatibility layer here keeps every
// Bootstrap-style data attribute and inline jQuery plugin call working without
// shipping Bootstrap's JavaScript bundle.
installLegacyUI(window.jQuery);
