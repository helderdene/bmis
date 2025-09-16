import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/map-data.js',
                'resources/js/manila-map.js',
                'resources/js/manila-map-widget.js'
            ],
            refresh: true,
        }),
    ],
});
