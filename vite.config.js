import { defineConfig } from "vite";
import vue from "@vitejs/plugin-vue";
import laravel from "laravel-vite-plugin";
import mkcert from "vite-plugin-mkcert";
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    server: {
        cors: {
            origin: /^https?:\/\/(?:(?:[^:]+\.)?localhost|digisol_template\.test|127\.0\.0\.1|\[::1\])(?::\d+)?$/,
        },
    },
    plugins: [
        vue(),
        tailwindcss(),
        mkcert(),
        laravel({
            input: [
                "resources/sass/app.scss",
                "resources/ts/app.ts",
                "resources/js/app.js",
            ],
            refresh: true,
        }),
    ],
    
});