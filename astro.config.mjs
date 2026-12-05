import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

export default defineConfig({
  site: 'https://vocalcoachingproject.net',
  trailingSlash: 'always',
  integrations: [sitemap({ filter: (page) => !['/prenota/', '/decisione-strategica/', '/peso-alle-idee/', '/grande-decisione/', '/privacy-policy/', '/cookie-policy/'].some((p) => page.includes(p)) })],
  build: { inlineStylesheets: 'always' },
});
