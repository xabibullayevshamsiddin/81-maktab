import { defineConfig } from 'vite';

// The Blade site serves committed public assets, including on PHP-only hosts.
export default defineConfig({
    publicDir: false,
    build: {
        outDir: 'public/temp/js',
        emptyOutDir: false,
        minify: 'esbuild',
        rollupOptions: {
            input: 'resources/js/about-campus.js',
            output: { entryFileNames: 'about-campus.js' },
        },
    },
});
