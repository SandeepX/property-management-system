import { installLegacyUI } from './legacy-ui.js';
import { registerNotificationReader } from './notifications.js';
import { registerAppUI } from './app-ui.js';

installLegacyUI(window.jQuery);

registerNotificationReader();
registerAppUI();
