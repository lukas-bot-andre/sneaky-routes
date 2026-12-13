(function () {
    'use strict';

    var TILE_URL = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
    var TILE_ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';
    var WALK_COLOR = '#3d78c8';
    var TRANSIT_COLOR = '#c0392b';

    function debounce(fn, wait) {
        var timer = null;
        return function () {
            var context = this;
            var args = arguments;
            window.clearTimeout(timer);
            timer = window.setTimeout(function () {
                fn.apply(context, args);
            }, wait);
        };
    }

    function setupAutocomplete(field) {
        var input = field.querySelector('input[type="text"]');
        var list = field.querySelector('.autocomplete');
        if (!input || !list) {
            return;
        }

        var prefix = input.name + '_';
        var hiddenStop = field.querySelector('input[name="' + prefix + 'stop_id"]');
        var hiddenLat = field.querySelector('input[name="' + prefix + 'lat"]');
        var hiddenLon = field.querySelector('input[name="' + prefix + 'lon"]');
        var matches = [];
        var activeIndex = -1;

        function resetSelection() {
            if (hiddenStop) { hiddenStop.value = ''; }
            if (hiddenLat) { hiddenLat.value = ''; }
            if (hiddenLon) { hiddenLon.value = ''; }
        }

        function close() {
            list.hidden = true;
            list.innerHTML = '';
            matches = [];
            activeIndex = -1;
        }

        function choose(match) {
            input.value = match.name;
            resetSelection();
            if (match.type === 'STOP' && match.id && hiddenStop) {
                hiddenStop.value = match.id;
            } else if (match.lat !== null && match.lon !== null && hiddenLat && hiddenLon) {
                hiddenLat.value = match.lat;
                hiddenLon.value = match.lon;
            }
            close();
        }

        function render() {
            list.innerHTML = '';
            matches.forEach(function (match, index) {
                var li = document.createElement('li');
                li.setAttribute('data-index', String(index));

                var name = document.createElement('span');
                name.className = 'ac-name';
                name.textContent = match.name;
                li.appendChild(name);

                if (match.area) {
                    var area = document.createElement('span');
                    area.className = 'ac-area';
                    area.textContent = match.area;
                    li.appendChild(area);
                }

                list.appendChild(li);
            });
            list.hidden = matches.length === 0;
            activeIndex = -1;
        }

        function highlight() {
            var items = list.querySelectorAll('li');
            items.forEach(function (item, index) {
                item.classList.toggle('active', index === activeIndex);
            });
        }

        var search = debounce(function (query) {
            if (query.trim().length < 2) {
                close();
                return;
            }
            window.fetch('/places?q=' + encodeURIComponent(query.trim()), {
                headers: { Accept: 'application/json' }
            }).then(function (response) {
                return response.ok ? response.json() : [];
            }).then(function (found) {
                matches = found;
                render();
            }).catch(function () {
                close();
            });
        }, 300);

        input.addEventListener('input', function () {
            resetSelection();
            search(input.value);
        });

        input.addEventListener('keydown', function (event) {
            if (list.hidden) {
                return;
            }
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                activeIndex = Math.min(activeIndex + 1, matches.length - 1);
                highlight();
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                activeIndex = Math.max(activeIndex - 1, 0);
                highlight();
            } else if (event.key === 'Enter' && activeIndex >= 0) {
                event.preventDefault();
                choose(matches[activeIndex]);
            } else if (event.key === 'Escape') {
                close();
            }
        });

        list.addEventListener('mousedown', function (event) {
            var li = event.target.closest('li');
            if (li) {
                event.preventDefault();
                choose(matches[Number(li.getAttribute('data-index'))]);
            }
        });

        input.addEventListener('blur', function () {
            window.setTimeout(close, 150);
        });
    }

    function setupSwap() {
        var button = document.getElementById('swap');
        var form = document.getElementById('trip-form');
        if (!button || !form) {
            return;
        }
        button.addEventListener('click', function () {
            var fields = form.querySelectorAll('[data-autocomplete]');
            if (fields.length < 2) {
                return;
            }
            var from = fields[0];
            var to = fields[1];
            ['stop_id', 'lat', 'lon'].forEach(function (suffix) {
                var a = from.querySelector('input[name="from_' + suffix + '"]');
                var b = to.querySelector('input[name="to_' + suffix + '"]');
                if (a && b) {
                    var tmp = a.value;
                    a.value = b.value;
                    b.value = tmp;
                }
            });
            var fromInput = from.querySelector('input[type="text"]');
            var toInput = to.querySelector('input[type="text"]');
            var tmp = fromInput.value;
            fromInput.value = toInput.value;
            toInput.value = tmp;
        });
    }

    function setupGeolocation() {
        var button = document.getElementById('geolocate');
        if (!button) {
            return;
        }
        button.addEventListener('click', function () {
            if (!navigator.geolocation) {
                return;
            }
            button.disabled = true;
            navigator.geolocation.getCurrentPosition(function (position) {
                var lat = document.getElementById('lat');
                var lon = document.getElementById('lon');
                if (lat && lon) {
                    lat.value = position.coords.latitude;
                    lon.value = position.coords.longitude;
                    button.form.submit();
                }
            }, function () {
                button.disabled = false;
            }, {
                enableHighAccuracy: true,
                timeout: 10000
            });
        });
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

    function setupMap() {
        var container = document.getElementById('map');
        if (!container || typeof L === 'undefined') {
            return;
        }

        var data = [];
        try {
            data = JSON.parse(container.getAttribute('data-geo') || '[]');
        } catch (error) {
            data = [];
        }

        var map = L.map(container);
        L.tileLayer(TILE_URL, { maxZoom: 19, attribution: TILE_ATTRIBUTION }).addTo(map);

        var bounds = L.latLngBounds();

        data.forEach(function (itinerary) {
            (itinerary.legs || []).forEach(function (leg) {
                if (leg.points) {
                    var line = L.polyline(decodePolyline(leg.points), {
                        color: legColor(leg),
                        weight: 5,
                        opacity: 0.9
                    }).addTo(map);
                    bounds.extend(line.getBounds());
                }
                if (leg.from && leg.from[0] !== null) {
                    bounds.extend([leg.from[0], leg.from[1]]);
                }
                if (leg.to && leg.to[0] !== null) {
                    bounds.extend([leg.to[0], leg.to[1]]);
                }
            });
        });

        if (bounds.isValid()) {
            map.fitBounds(bounds.pad(0.15));
        } else {
            map.setView([52.52, 13.405], 12);
        }
    }

    function init() {
        document.querySelectorAll('[data-autocomplete]').forEach(setupAutocomplete);
        setupSwap();
        setupGeolocation();
        setupMap();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
