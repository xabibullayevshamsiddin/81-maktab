import { defineConfig } from 'vite';

// Built separately so each page downloads only its own scene.
export default defineConfig({
    publicDir: false,
    build: {
        outDir: 'public/temp/js',
        emptyOutDir: false,
        minify: 'esbuild',
        rollupOptions: { input: 'resources/js/school-tour.js', output: { entryFileNames: 'school-tour.js', inlineDynamicImports: true } },
    },
});
