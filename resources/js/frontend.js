import { installLegacyUI } from './legacy-ui.js';
import { registerNotificationReader } from './notifications.js';
import { registerAppUI } from './app-ui.js';

installLegacyUI(window.jQuery);

registerNotificationReader();
registerAppUI();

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
