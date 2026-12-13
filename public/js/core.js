/**
 * Pure frontend helpers shared between the app UI and the Node test suite
 * (tests/frontend). This module must not touch the DOM so it can be imported
 * in Node as well as in the browser.
 */

var TILE_URL = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
var TILE_ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';
var WALK_COLOR = '#3d78c8';
var TRANSIT_COLOR = '#c0392b';

function debounce(fn, wait) {
    var timer = null;
    return function () {
        var context = this;
        var args = arguments;
        clearTimeout(timer);
        timer = setTimeout(function () {
            fn.apply(context, args);
        }, wait);
    };
}

function buildPlacesUrl(query) {
    var trimmed = (query || '').trim();
    if (trimmed.length < 2) {
        return null;
    }
    return '/places?q=' + encodeURIComponent(trimmed);
}

function decodePolyline(encoded) {
    var coordinates = [];
    var index = 0;
    var lat = 0;
    var lng = 0;
    var factor = 100000;

    while (index < encoded.length) {
        var byte = 0;
        var shift = 0;
        var result = 0;

        do {
            byte = encoded.charCodeAt(index) - 63;
            result |= (byte & 0x1f) << shift;
            shift += 5;
            index += 1;
        } while (byte >= 0x20);

        lat += (result & 1) ? ~(result >> 1) : (result >> 1);

        byte = 0;
        shift = 0;
        result = 0;

        do {
            byte = encoded.charCodeAt(index) - 63;
            result |= (byte & 0x1f) << shift;
            shift += 5;
            index += 1;
        } while (byte >= 0x20);

        lng += (result & 1) ? ~(result >> 1) : (result >> 1);

        coordinates.push([lat / factor, lng / factor]);
    }

    return coordinates;
}

function legColor(leg) {
    if (leg.color) {
        return leg.color.charAt(0) === '#' ? leg.color : '#' + leg.color;
    }
    if (leg.mode === 'WALK') {
        return WALK_COLOR;
    }
    return TRANSIT_COLOR;
}

export {
    TILE_URL,
    TILE_ATTRIBUTION,
    WALK_COLOR,
    TRANSIT_COLOR,
    debounce,
    buildPlacesUrl,
    decodePolyline,
    legColor
};
