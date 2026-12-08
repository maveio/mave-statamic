import { createRequire } from 'node:module';
import vue2 from '@vitejs/plugin-vue2';

const require = createRequire(import.meta.url);

export default function statamic5(options) {
    return vue2({ ...options, compiler: require('vue/compiler-sfc') });
}
