if (typeof L !== 'undefined') {
    const mapContainer = document.getElementById('map');
    if (mapContainer) {
        const map = L.map('map').setView([39.0, 35.0], 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        (eventsData || []).forEach(ev => {
            const lat = parseFloat(ev.latitude) || 39.0;
            const lng = parseFloat(ev.longitude) || 35.0;
            const marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup(`<strong>${ev.title}</strong><br>${ev.city}<br>${ev.date_time}<br>Remaining: ${Math.max(0, ev.remaining)}`);
        });
    }
}
