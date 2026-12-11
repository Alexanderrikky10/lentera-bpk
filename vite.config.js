import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/public-motion.js',
                'resources/js/pwa.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        // Kunci ke IPv4 loopback: literal IPv6 ([::1]) TIDAK valid sebagai
        // sumber CSP sehingga browser memblokir CSS/JS dev. Host dalam berkas
        // public/hot harus sama dengan origin yang diizinkan CSP.
        host: '127.0.0.1',
        port: 5173,
        strictPort: true,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
