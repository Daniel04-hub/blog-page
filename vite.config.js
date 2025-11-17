import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwind from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        tailwind(),
        laravel({
            input: ['vendor/osamanagi/filament-abyss-theme/resources/css/theme.css','resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
