import test from 'node:test';
import assert from 'node:assert/strict';
import { existsSync, readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';

const root = join(dirname(fileURLToPath(import.meta.url)), '..', '..');
const read = (rel) => readFileSync(join(root, rel), 'utf8');

test('the service worker precaches only assets that exist', () => {
    const worker = read('public/sw.js');
    const match = worker.match(/var SHELL_ASSETS = \[([\s\S]*?)\];/);

    assert.ok(match, 'SHELL_ASSETS list found');

    const assets = [...match[1].matchAll(/'(\/[^']*)'/g)].map((m) => m[1]);

    assert.ok(assets.length >= 15, 'shell list is populated');
    assert.ok(assets.includes('/'));
    assert.ok(worker.includes("var OFFLINE_URL = '/offline'"));
    assert.ok(match[1].includes('OFFLINE_URL'));
    assert.ok(assets.includes('/manifest.webmanifest'));

    for (const asset of assets) {
        if (asset === '/' || asset === '/offline') {
            continue;
        }
        assert.ok(existsSync(join(root, 'public', asset)), asset + ' exists');
    }
});

test('no CDN references remain in the shipped frontend', () => {
    const files = [
        'resources/views/layouts/app.blade.php',
        'public/sw.js',
        'public/js/app.js',
        'public/js/core.js'
    ];

    for (const file of files) {
        const content = read(file);

        assert.ok(!content.includes('unpkg.com'), file + ' must not reference unpkg.com');
        assert.ok(!content.includes('cdnjs.cloudflare.com'), file + ' must not reference cdnjs');
    }
});

test('the layout wires manifest, theme color and the module script', () => {
    const layout = read('resources/views/layouts/app.blade.php');

    assert.ok(layout.includes('manifest.webmanifest'));
    assert.ok(layout.includes('name="theme-color"'));
    assert.ok(layout.includes('type="module"'));
    assert.ok(layout.includes('vendor/font-awesome/css/all.min.css'));
    assert.ok(layout.includes('vendor/leaflet/leaflet.js'));
});

test('the app registers the service worker and imports the core module', () => {
    const app = read('public/js/app.js');

    assert.ok(app.includes('navigator.serviceWorker.register'));
    assert.ok(app.includes("from './core.js'"));
});

test('bundled vendor assets are complete', () => {
    const files = [
        'public/vendor/leaflet/leaflet.js',
        'public/vendor/leaflet/leaflet.css',
        'public/vendor/leaflet/images/marker-icon.png',
        'public/vendor/leaflet/images/marker-icon-2x.png',
        'public/vendor/leaflet/images/marker-shadow.png',
        'public/vendor/leaflet/images/layers.png',
        'public/vendor/leaflet/images/layers-2x.png',
        'public/vendor/font-awesome/css/all.min.css',
        'public/vendor/font-awesome/webfonts/fa-solid-900.woff2',
        'public/vendor/font-awesome/webfonts/fa-regular-400.woff2',
        'public/vendor/font-awesome/webfonts/fa-brands-400.woff2',
        'public/vendor/font-awesome/webfonts/fa-v4compatibility.woff2'
    ];

    for (const file of files) {
        assert.ok(existsSync(join(root, file)), file + ' exists');
    }
});
