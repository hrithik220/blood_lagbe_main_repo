import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import lucideIcons from './build/lucide-icons-plugin.js';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        lucideIcons(),
    ],
});
