/*
 * Alpine helper for notification "mark as read" actions.
 *
 * Replaces the old jQuery $.ajax calls with fetch(). The markup uses
 * x-data="notificationReader" and x-on:click="markRead($el.dataset.id)".
 */
export function registerNotificationReader() {
    document.addEventListener('alpine:init', () => {
        if (!window.Alpine) {
            return;
        }

        window.Alpine.data('notificationReader', () => ({
            markRead(url) {
                if (!url) {
                    return;
                }

                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                window.fetch(url, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                }).catch((error) => {
                    console.error('Notification mark-as-read failed', error);
                });
            },
        }));
    });
}
