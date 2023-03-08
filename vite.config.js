import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel([
            'resources/css/audit.css'
        ]),
    ],
    resolve: {
        alias: {
            'audit': '/resources/css/audit.css',
        }
    }
});
