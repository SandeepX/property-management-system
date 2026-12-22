import { installLegacyUI } from './legacy-ui.js';
import { registerNotificationReader } from './notifications.js';
import { registerAppUI } from './app-ui.js';

// The legacy frontend views load jQuery and their own classic scripts before
// this deferred module. Installing the compatibility layer here keeps every
// Bootstrap-style data attribute and inline jQuery plugin call working without
// shipping Bootstrap's JavaScript bundle.
installLegacyUI(window.jQuery);

// App UI behaviour (notifications) uses Alpine.js instead of jQuery AJAX.
registerNotificationReader();
registerAppUI();

// jQuery plugins stay in use for galleries. Re-attach them to markup that
// Livewire renders after an async search update.
function initGalleryPlugins(root = document) {
    const $ = window.jQuery;

    if (!$ || !$.fn.magnificPopup) {
        return;
    }

    $(root).find('.property-magnify-gallery').each(function () {
        const $gallery = $(this);

        if ($gallery.data('magnificPopup')) {
            return;
        }

        $gallery.magnificPopup({
            delegate: 'a',
            type: 'image',
            gallery: { enabled: true },
        });
    });
}

document.addEventListener('livewire:init', () => {
    window.Livewire.hook('morphed', ({ el }) => {
        initGalleryPlugins(el);
    });
});
