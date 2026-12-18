import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/scss/app.scss', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    css: {
        preprocessorOptions: {
            // Bootstrap 5.3 hâlâ eski Sass söz dizimini kullanıyor; yalnızca bağımlılık uyarıları susturulur.
            scss: { quietDeps: true },
        },
    },
    server: {
        watch: { ignored: ['**/storage/framework/views/**'] },
    },
});
