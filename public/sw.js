/*
 * Service worker for sneaky-routes.
 *
 * Strategy:
 * - The app shell (layout, CSS, JS, bundled vendor assets, icons) is precached
 *   on install and served cache-first, so the app opens offline.
 * - Navigations go network-first and fall back to the offline page when the
 *   network is unavailable.
 * - OpenStreetMap tiles are cached cache-first into a bounded LRU-ish cache so
 *   previously seen map sections keep working offline.
 * - Bump VERSION whenever public assets change so clients pick up a fresh
 *   shell cache.
 */

(function () {
    'use strict';

    var VERSION = '1';
    var SHELL_CACHE = 'sneaky-routes-shell-' + VERSION;
    var TILE_CACHE = 'sneaky-routes-tiles-' + VERSION;
    var MAX_TILES = 200;
    var OFFLINE_URL = '/offline';

    var SHELL_ASSETS = [
        '/',
        OFFLINE_URL,
        '/css/app.css',
        '/js/app.js',
        '/js/core.js',
        '/manifest.webmanifest',
        '/icons/icon-192.png',
        '/icons/icon-512.png',
        '/vendor/leaflet/leaflet.css',
        '/vendor/leaflet/leaflet.js',
        '/vendor/leaflet/images/marker-icon.png',
        '/vendor/leaflet/images/marker-icon-2x.png',
        '/vendor/leaflet/images/marker-shadow.png',
        '/vendor/font-awesome/css/all.min.css',
        '/vendor/font-awesome/webfonts/fa-solid-900.woff2',
        '/vendor/font-awesome/webfonts/fa-regular-400.woff2',
        '/vendor/font-awesome/webfonts/fa-brands-400.woff2',
        '/vendor/font-awesome/webfonts/fa-v4compatibility.woff2'
    ];

    self.addEventListener('install', function (event) {
        event.waitUntil(
            caches.open(SHELL_CACHE).then(function (cache) {
                return cache.addAll(SHELL_ASSETS);
            })
        );
    });

    self.addEventListener('activate', function (event) {
        event.waitUntil(
            caches.keys().then(function (names) {
                return Promise.all(names.map(function (name) {
                    if (name === SHELL_CACHE || name === TILE_CACHE) {
                        return undefined;
                    }
                    return caches.delete(name);
                }));
            }).then(function () {
                return self.clients.claim();
            })
        );
    });

    function cacheFirst(request, cacheName) {
        return caches.open(cacheName).then(function (cache) {
            return cache.match(request).then(function (cached) {
                if (cached) {
                    return cached;
                }
                return fetch(request).then(function (response) {
                    if (response.ok) {
                        cache.put(request, response.clone());
                    }
                    return response;
                });
            });
        });
    }

    function trimTiles(cache) {
        return cache.keys().then(function (keys) {
            if (keys.length <= MAX_TILES) {
                return undefined;
            }
            return Promise.all(keys.slice(0, keys.length - MAX_TILES).map(function (key) {
                return cache.delete(key);
            }));
        });
    }

    self.addEventListener('fetch', function (event) {
        var request = event.request;
        if (request.method !== 'GET') {
            return;
        }

        var url = new URL(request.url);

        if (url.hostname === 'tile.openstreetmap.org') {
            event.respondWith(cacheFirst(request, TILE_CACHE).then(function (response) {
                caches.open(TILE_CACHE).then(trimTiles);
                return response;
            }));
            return;
        }

        if (url.origin !== self.location.origin) {
            return;
        }

        if (request.mode === 'navigate') {
            event.respondWith(
                fetch(request).catch(function () {
                    return caches.match(request).then(function (cached) {
                        return cached || caches.match(OFFLINE_URL);
                    });
                })
            );
            return;
        }

        if (SHELL_ASSETS.indexOf(url.pathname) !== -1 || url.pathname.indexOf('/vendor/') === 0 || url.pathname.indexOf('/icons/') === 0) {
            event.respondWith(cacheFirst(request, SHELL_CACHE));
        }
    });
})();
