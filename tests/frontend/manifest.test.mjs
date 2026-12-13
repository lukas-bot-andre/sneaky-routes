import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';

const root = join(dirname(fileURLToPath(import.meta.url)), '..', '..');
const manifest = JSON.parse(readFileSync(join(root, 'public', 'manifest.webmanifest'), 'utf8'));

function pngSize(file) {
    const buf = readFileSync(file);
    assert.equal(buf.readUInt32BE(0), 0x89504e47, 'PNG signature');

    return { width: buf.readUInt32BE(16), height: buf.readUInt32BE(20) };
}

test('manifest has the required PWA fields', () => {
    assert.equal(manifest.start_url, '/');
    assert.equal(manifest.scope, '/');
    assert.equal(manifest.display, 'standalone');
    assert.match(manifest.theme_color, /^#[0-9a-f]{6}$/i);
    assert.ok(manifest.name.length > 0);
    assert.ok(['en', 'de', 'fr', 'es'].includes(manifest.lang));
});

test('manifest icons exist with matching dimensions', () => {
    assert.ok(manifest.icons.length >= 4);

    for (const icon of manifest.icons) {
        const file = join(root, 'public', icon.src.replace(/^\//, ''));
        const { width, height } = pngSize(file);
        const [expectedWidth, expectedHeight] = icon.sizes.split('x').map(Number);

        assert.equal(width, expectedWidth, icon.src + ' width');
        assert.equal(height, expectedHeight, icon.src + ' height');
        assert.equal(icon.type, 'image/png');
    }
});

test('manifest includes a maskable icon', () => {
    assert.ok(manifest.icons.some((icon) => icon.purpose === 'maskable'));
});
