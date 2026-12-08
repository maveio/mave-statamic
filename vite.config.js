import { fileURLToPath } from 'node:url';
import statamic from '@statamic/cms/vite-plugin';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue2 from 'mave-statamic-vue2-build';

export default defineConfig(({ mode }) => {
    const statamic5 = mode === 'statamic5';
    const template = { compilerOptions: { isCustomElement: (tag) => tag.startsWith('mave-') } };

    return {
        resolve: {
            alias: {
                'mave-statamic-fieldtype': fileURLToPath(
                    new URL(`./resources/js/${statamic5 ? 'statamic5' : 'statamic6'}.js`, import.meta.url)
                ),
            },
        },
        plugins: [
            statamic5 ? vue2({ template }) : statamic({ vue: { template } }),
            laravel({
                buildDirectory: statamic5 ? 'build' : 'build-v6',
                input: [
                    'resources/js/mave-fieldtype.js',
                    'resources/css/mave-fieldtype.css',
                ],
                hotFile: statamic5 ? 'dist/vite-v5.hot' : 'dist/vite-v6.hot',
                publicDirectory: 'dist',
            }),
        ],
    };
});
