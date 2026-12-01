import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

export default defineConfig({
  site: 'https://vocalcoachingproject.net',
  trailingSlash: 'always',
  integrations: [sitemap({ filter: (page) => !page.includes('/percorsi-individuali/') })],
  build: { inlineStylesheets: 'always' },
});
