import test from 'node:test';
import assert from 'node:assert/strict';

import {
    buildPlacesUrl,
    debounce,
    decodePolyline,
    legColor,
    TRANSIT_COLOR,
    WALK_COLOR
} from '../../public/js/core.js';

test('decodePolyline decodes the reference polyline', () => {
    const points = decodePolyline('_p~iF~ps|U_ulLnnqC_mqNvxq`@');

    assert.deepEqual(points, [
        [38.5, -120.2],
        [40.7, -120.95],
        [43.252, -126.453]
    ]);
});

test('decodePolyline decodes a two-point Berlin polyline', () => {
    const points = decodePolyline('{dq_IowzpAsq@o}O');

    assert.deepEqual(points, [
        [52.5219, 13.4132],
        [52.53, 13.5]
    ]);
});

test('decodePolyline handles empty input and the origin', () => {
    assert.deepEqual(decodePolyline(''), []);
    assert.deepEqual(decodePolyline('??'), [[0, 0]]);
});

test('legColor prefers route colors delivered by the API', () => {
    assert.equal(legColor({ color: '#a1b2c3' }), '#a1b2c3');
    assert.equal(legColor({ color: 'a1b2c3' }), '#a1b2c3');
    assert.equal(legColor({ mode: 'WALK' }), WALK_COLOR);
    assert.equal(legColor({ mode: 'BUS' }), TRANSIT_COLOR);
});

test('buildPlacesUrl trims, encodes and rejects short queries', () => {
    assert.equal(buildPlacesUrl('  Berlin Hbf  '), '/places?q=Berlin%20Hbf');
    assert.equal(buildPlacesUrl('caf\u00e9 bar'), '/places?q=caf%C3%A9%20bar');
    assert.equal(buildPlacesUrl('x'), null);
    assert.equal(buildPlacesUrl('  x  '), null);
    assert.equal(buildPlacesUrl(''), null);
    assert.equal(buildPlacesUrl(null), null);
});

test('debounce fires only the trailing call', async () => {
    let calls = 0;
    const fn = debounce(() => {
        calls += 1;
    }, 30);

    fn();
    fn();
    fn();

    assert.equal(calls, 0);

    await new Promise((resolve) => {
        setTimeout(resolve, 90);
    });

    assert.equal(calls, 1);
});
