import { defineConfig } from 'vite';

// The Blade site serves committed public assets, including on PHP-only hosts.
export default defineConfig({
    publicDir: false,
    build: {
        outDir: 'public/temp/js',
        emptyOutDir: false,
        minify: 'esbuild',
        lib: { entry: 'resources/js/about-campus.js', formats: ['es'], fileName: () => 'about-campus.js' },
    },
});
