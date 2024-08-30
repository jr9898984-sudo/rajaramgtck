import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/lib/owlcarousel/assets/owl.carousel.min.css','resources/css/bootstrap.min.css','resources/css/bootstrap.min.css','resources/css/style.css?v=1','resources/lib/easing/easing.min.js','resources/lib/waypoints/waypoints.min.js','resources/lib/owlcarousel/owl.carousel.min.js','resources/js/main.js'],
            refresh: true,
        }),
    ],
});
