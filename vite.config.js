import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 
                'resources/css/style.css', 
                'resources/css/guest.css',
                'resources/css/landingpage.css', 
                'resources/js/app.js',
                'resources/js/guest.js'
            ],
            refresh: true,
        }),
    ],
});
