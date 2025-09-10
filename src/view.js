document.addEventListener('DOMContentLoaded', function () {
    const mapContainers = document.querySelectorAll('[id^="map-container-"]');

    mapContainers.forEach(function (container) {
        if (typeof mapData !== 'undefined' && mapData.stores) {
            // Use the first store's coordinates to center the map, or a default
            const initialCoords = mapData.stores.length > 0 && mapData.stores[0].latitude !== 0 
                ? [mapData.stores[0].latitude, mapData.stores[0].longitude] 
                : [55.533, 11.533]; // Default to Dianalund center

            const map = L.map(container).setView(initialCoords, 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const markers = [];

            mapData.stores.forEach(function (store) {
                if (store.latitude && store.longitude && (store.latitude !== 0 || store.longitude !== 0)) {
                    const marker = L.marker([store.latitude, store.longitude]);
                    
                    let popupContent = `<b>${store.name}</b>`;
                    if (store.address) popupContent += `<br>${store.address}, ${store.postal} ${store.city}`;
                    if (store.phone) popupContent += `<br>Tlf: <a href="tel:${store.phone}">${store.phone}</a>`;
                    if (store.email) popupContent += `<br><a href="mailto:${store.email}">Email</a>`;
                    if (store.website) popupContent += `<br><a href="${store.website}" target="_blank" rel="noopener">Hjemmeside</a>`;
                    
                    const socials = [];
                    if (store.facebook) socials.push(`<a href="${store.facebook}" target="_blank" rel="noopener">Facebook</a>`);
                    if (store.instagram) socials.push(`<a href="${store.instagram}" target="_blank" rel="noopener">Instagram</a>`);
                    if(socials.length > 0) popupContent += `<br>${socials.join(' | ')}`;

                    marker.bindPopup(popupContent);
                    markers.push(marker);
                }
            });

            if (markers.length > 0) {
                const featureGroup = L.featureGroup(markers).addTo(map);
                map.fitBounds(featureGroup.getBounds().pad(0.1));
            }
        }
    });
});
