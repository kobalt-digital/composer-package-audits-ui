import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // publicDirectory: './resources/dist',
            input: [
                './resources/css/audit.css',
                // './resources/js/app.js',
            ],
            refresh: true,
            // refresh: [
            //     ...refreshPaths,
            //     'app/Http/Livewire/**',
            // ],
        }),
    ],
});
