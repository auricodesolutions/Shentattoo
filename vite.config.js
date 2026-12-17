import { defineConfig } from 'vite';
import { cpSync, mkdirSync } from 'node:fs';
import { writePageMetadata } from './scripts/build-seo.js';
import { products } from './src/data/products.js';

export default defineConfig({
  server: { proxy: { '/api': 'http://127.0.0.1:8091', '/uploads': 'http://127.0.0.1:8091', '/admin': 'http://127.0.0.1:8091' } },
  build: { target: 'esnext', emptyOutDir: false },
  plugins: [{ name: 'studio-assets', closeBundle() { for (const product of products) { mkdirSync('dist/shop/' + product.id, { recursive: true }); cpSync('dist/index.html', 'dist/shop/' + product.id + '/index.html'); } cpSync('assets', 'dist/assets', { recursive: true }); cpSync('favicon.ico', 'dist/favicon.ico'); for (const folder of ['admin','api','storage','uploads']) { cpSync(folder, 'dist/' + folder, { recursive: true, filter: source => !source.endsWith('.sqlite') && !source.endsWith('.sqlite-journal') }); } cpSync('.htaccess', 'dist/.htaccess'); for (const file of ['robots.txt', 'sitemap.xml', '404.php', 'router.php']) cpSync(file, 'dist/' + file); mkdirSync('dist/shop', { recursive: true }); cpSync('dist/index.html', 'dist/shop/index.html'); mkdirSync('dist/work', { recursive: true }); cpSync('dist/index.html', 'dist/work/index.html'); mkdirSync('dist/reviews', { recursive: true }); cpSync('dist/index.html', 'dist/reviews/index.html'); mkdirSync('dist/booking', { recursive: true }); cpSync('dist/index.html', 'dist/booking/index.html'); writePageMetadata(); } }],
});






