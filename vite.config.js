import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import { defineConfig, lazyPlugins } from 'vite-plus';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/passkeys.js',
                'resources/js/site.js',
            ],
            refresh: true,
            fonts: [
                // Self-hosted so builds never depend on a font CDN being reachable.
                local('Instrument Sans', {
                    variants: [400, 500, 600].map((weight) => ({
                        src: [
                            `resources/fonts/instrument-sans/instrument-sans-${weight}-normal.woff2`,
                            `resources/fonts/instrument-sans/instrument-sans-${weight}-normal.woff`,
                        ],
                        weight,
                    })),
                }),
            ],
        }),
        tailwindcss(),
    ]),
    server: {
        cors: true,
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/storage/framework/views/**',
                '**/vendor/**',
            ],
        },
    },
});
