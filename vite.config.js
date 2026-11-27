import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
    // ✅ Agrega esto para silenciar las advertencias blc
    css: {
        preprocessorOptions: {
            scss: {
                api: 'modern-compiler', // o 'legacy'
                silenceDeprecations: ['legacy-js-api', 'import'],
            },
        },
    },
});
