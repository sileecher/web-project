document.addEventListener("DOMContentLoaded", () => {

    console.log("map.js loaded", { BASE_URL });

    if (!document.getElementById("map")) {
        console.warn("No #map on this page.");
        return;
    }

    const map = L.map("map").setView([39.92, 32.85], 6);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "&copy; OpenStreetMap contributors"
    }).addTo(map);

    const cluster = L.markerClusterGroup();

    fetch(BASE_URL + "/api/events.php")
        .then(r => r.json())
        .then(events => {
            console.log("API events:", events);

            events.forEach(ev => {
                if (!ev.latitude || !ev.longitude) return;

                const marker = L.marker([ev.latitude, ev.longitude]);

                marker.bindPopup(`
                    <strong>${ev.title}</strong><br>
                    ${ev.city}<br>
                    ${ev.date_time}<br>
                    <a href="${BASE_URL}/public/event_detail.php?id=${ev.id}">
                        View details →
                    </a>
                `);

                cluster.addLayer(marker);
            });

            map.addLayer(cluster);
        })
        .catch(err => console.error("MAP ERROR:", err));
});
