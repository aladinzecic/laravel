import './bootstrap';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import './datetime';

document.addEventListener('DOMContentLoaded', function () {

    const mapEl = document.getElementById('map');
    if (!mapEl) return;

    const map = L.map('map', {
        zoomControl: false,
        scrollWheelZoom: true,
    }).setView([44.8176, 20.4569], 13);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '© OpenStreetMap © CARTO',
        maxZoom: 19
    }).addTo(map);

    L.control.zoom({ position: 'bottomright' }).addTo(map);

    // 👉 FETCH STATIONS FROM LARAVEL
    fetch('/api/stations')
        .then(res => res.json())
        .then(stations => {

            if (!stations || stations.length === 0) {
                console.warn('No stations found');
                return;
            }

            // 🔵 DRAW STATIONS
            stations.forEach((station, index) => {

                const coords = [station.latitude, station.longitude];

                L.circleMarker(coords, {
                    radius: index === 0 ? 9 : 6,
                    fillColor: index === 0 ? '#0a0a0a' : '#555',
                    color: '#0a0a0a',
                    weight: 2,
                    fillOpacity: 1
                })
                .addTo(map)
                .bindTooltip(station.name, {
                    permanent: true,
                    direction: 'top',
                    offset: [0, -10],
                    className: 'station-label'
                });
            });

            // 🚍 OSRM ROUTE (lat,lng format reversed for OSRM)
            const coords = stations
                .map(s => s.longitude + ',' + s.latitude)
                .join(';');

            fetch(`https://router.project-osrm.org/route/v1/driving/${coords}?overview=full&geometries=geojson`)
                .then(r => r.json())
                .then(data => {

                    if (!data.routes || !data.routes.length) {
                        console.error('No route found');
                        return;
                    }

                    const routeCoords = data.routes[0].geometry.coordinates;
                    const leafletCoords = routeCoords.map(c => [c[1], c[0]]);

                    // 🛣️ DRAW ROUTE (LINIJA IZMEĐU STANICA) - ZAKOMENTARISANO
                    /*
                    L.polyline(leafletCoords, {
                        color: '#0a0a0a',
                        weight: 4,
                        opacity: 0.9,
                    }).addTo(map);
                    */

                    // 🚌 BUS ICON
                    const busIcon = L.divIcon({
                        className: '',
                        html: '<div style="width:14px;height:14px;border-radius:50%;background:#0a0a0a;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.3);"></div>',
                        iconSize: [14, 14],
                        iconAnchor: [7, 7],
                    });

                })
                .catch(err => console.error('OSRM greška:', err));

        })
        .catch(err => console.error('Stations fetch error:', err));
});