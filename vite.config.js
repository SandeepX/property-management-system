import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/frontend.css',
                'resources/css/frontend-theme.css',
                'resources/css/admin.css',
                'resources/css/admin-datatables.css',
                'resources/css/admin-custom.css',
                'resources/js/app.js',
                'resources/js/frontend.js',
                'resources/js/admin.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        outDir: 'public/build',
        emptyOutDir: true,
    },
});
