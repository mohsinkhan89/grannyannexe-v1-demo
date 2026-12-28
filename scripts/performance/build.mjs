import { readFile, writeFile } from 'node:fs/promises';
import { transform } from 'esbuild';

// Keep files beside their sources so relative image/font URLs remain unchanged.
// No selector purging: Blade, sliders and popup states all use dynamic classes.
const minified = new Map();
for (const name of ['main', 'custom', 'animate', 'gallery', 'cookie', 'flaticon_barsi']) {
    const path = `public/frontend/assets/css/${name}`;
    let source = await readFile(`${path}.css`, 'utf8');
    if (name === 'main') source = source.replace(/@import url\(https:\/\/fonts\.googleapis\.com\/[^\n]+\n/g, '');
    if (name === 'flaticon_barsi') source = source.replace(/@font-face\s*\{/, '@font-face{font-display:swap;');
    const result = await transform(source, { loader: 'css', minify: true, target: 'es2020' });
    minified.set(`${name}.min.css`, result.code);
    console.log(`${name}: ${Buffer.byteLength(source)} -> ${Buffer.byteLength(result.code)} bytes`);
}

// Preserve the original cascade, including the homepage's final slider override,
// while avoiding fourteen competing render-blocking HTTP/1.1 requests.
const styles = ['fonts.css', 'bootstrap.min.css', 'swiper-bundle.min.css', 'all.min.css', 'icon-subsets.css',
    'flaticon_barsi.min.css', 'nice-select.css', 'animate.min.css', 'magnific-popup.css',
    'main.min.css', 'custom.min.css', 'gallery.min.css', 'cookie.min.css', 'fancybox-6.1.min.css'];
let combined = '';
for (const name of styles) combined += (minified.get(name) ?? await readFile(`public/frontend/assets/css/${name}`, 'utf8')) + '\n';
combined = combined.replace(/@charset\s+[^;]+;/g, '').replace(/font-display:\s*block/g, 'font-display:swap');
for (const name of ['site', 'home']) {
    const source = combined + (name === 'home' ? await readFile('public/frontend/assets/css/swiper-home.min.css', 'utf8') : '');
    const result = await transform(source, {loader:'css', minify:true, target:'es2020'});
    await writeFile(`public/frontend/assets/css/${name}.min.css`, result.code);
    console.log(`${name} bundle: ${Buffer.byteLength(result.code)} bytes`);
}
