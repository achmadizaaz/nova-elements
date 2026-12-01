// Copies the Bootstrap Icons font, stylesheet and license into assets/vendor, and writes the
// icon list in the format Elementor's icon picker fetches: { "icons": [ "alarm", ... ] }.
// Run with: npm run vendor:icons
import { copyFileSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';

const source = 'node_modules/bootstrap-icons';
const target = 'assets/vendor/bootstrap-icons';
mkdirSync(`${target}/fonts`, { recursive: true });

for (const file of ['bootstrap-icons.woff2', 'bootstrap-icons.woff']) {
  copyFileSync(`${source}/font/fonts/${file}`, `${target}/fonts/${file}`);
}
copyFileSync(`${source}/font/bootstrap-icons.min.css`, `${target}/bootstrap-icons.min.css`);
copyFileSync(`${source}/LICENSE`, `${target}/LICENSE`);

const icons = Object.keys(JSON.parse(readFileSync(`${source}/font/bootstrap-icons.json`, 'utf8'))).sort();
writeFileSync(`${target}/bootstrap-icons.json`, JSON.stringify({ icons }));
const { version } = JSON.parse(readFileSync(`${source}/package.json`, 'utf8'));
console.log(`Bootstrap Icons ${version}: ${icons.length} icons copied to ${target}`);
