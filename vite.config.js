import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';

// Pour tester sur téléphone (même WiFi) : dans .env mettre par ex. VITE_DEV_ORIGIN=http://192.168.0.200:5173
const devOrigin = process.env.VITE_DEV_ORIGIN;
const devOriginUrl = devOrigin ? new URL(devOrigin) : null;

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
    server: {
        host: true,
        origin: devOrigin || undefined,
        hmr: devOriginUrl
            ? { host: devOriginUrl.hostname, port: Number(devOriginUrl.port) || 5173 }
            : undefined,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
