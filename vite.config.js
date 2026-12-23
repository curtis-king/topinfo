import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/admin.css', 'resources/js/admin.js', 'resources/css/site.css', 'resources/js/site.js', 'resources/css/sfec.css', 'resources/js/sfec.js', 'resources/css/auth.css', 'resources/js/auth.js'],
            refresh: true,
        }),
    ],
});
