import {
    defineConfig
} from 'vite';
import laravel from 'laravel-vite-plugin';
import flux from 'laravel-flux/vite';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: [`resources/views/**/*`],
        }),
        flux(),
        tailwindcss(),
    ],
    server: {
        cors: true,
    },
});