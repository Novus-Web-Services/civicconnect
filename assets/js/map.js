// CivicConnect - Map JavaScript

let map = null;
let markers = [];
let currentMarker = null;

/**
 * Initialize map for complaint view
 */
function initializeMap(elementId, lat = 20.5937, lng = 78.9629, zoom = 5) {
    map = L.map(elementId).setView([lat, lng], zoom);
    
    // Add tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19,
        minZoom: 2
    }).addTo(map);
    
    // Add search control
    addSearchControl();
    
    return map;
}

/**
 * Add marker to map
 */
function addMarker(lat, lng, title = '', icon = null) {
    let markerOptions = {};
    
    if (icon) {
        markerOptions.icon = icon;
    }
    
    const marker = L.marker([lat, lng], markerOptions)
        .addTo(map)
        .bindPopup(title);
    
    markers.push(marker);
    return marker;
}

/**
 * Remove marker from map
 */
function removeMarker(marker) {
    map.removeLayer(marker);
    markers = markers.filter(m => m !== marker);
}

/**
 * Clear all markers
 */
function clearMarkers() {
    markers.forEach(marker => map.removeLayer(marker));
    markers = [];
}

/**
 * Set map center
 */
function setMapCenter(lat, lng, zoom = 13) {
    map.setView([lat, lng], zoom);
}

/**
 * Add heatmap layer
 */
function addHeatmapLayer(data) {
    // Convert complaint data to heatmap format
    const heatData = data.map(complaint => [
        complaint.location_lat,
        complaint.location_lng,
        1 // Intensity
    ]);
    
    // Add heatmap layer
    const heat = L.heatLayer(heatData, {
        radius: 25,
        blur: 15,
        max: 1.0,
        gradient: {0.4: 'blue', 0.65: 'lime', 1.0: 'red'}
    }).addTo(map);
    
    return heat;
}

/**
 * Add search control to map
 */
function addSearchControl() {
    const searchBox = L.control.geocoder({
        defaultMarkGeocode: false
    })
    .on('markgeocode', function(e) {
        const bbox = e.geocode.bbox;
        const poly = L.polygon([
            [bbox.getSouthEast().lat, bbox.getSouthWest().lng],
            [bbox.getSouthEast().lat, bbox.getNorthEast().lng],
            [bbox.getNorthWest().lat, bbox.getNorthEast().lng],
            [bbox.getNorthWest().lat, bbox.getSouthWest().lng]
        ]).addTo(map);
        map.fitBounds(poly.getBounds());
        polyline = poly;
    })
    .addTo(map);
}

/**
 * Load complaints on map
 */
function loadComplaintsOnMap(complaints) {
    clearMarkers();
    
    complaints.forEach(complaint => {
        if (complaint.location_lat && complaint.location_lng) {
            const statusColor = getStatusMarkerColor(complaint.status);
            const icon = L.divIcon({
                className: 'complaint-marker',
                html: `<div style="background-color: ${statusColor}; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; font-weight: bold; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                        <i class="fas fa-map-pin"></i>
                       </div>`,
                iconSize: [30, 30],
                iconAnchor: [15, 30]
            });
            
            const marker = L.marker(
                [complaint.location_lat, complaint.location_lng],
                {icon: icon}
            ).addTo(map);
            
            const popupHtml = `
                <div>
                    <h6>${complaint.title}</h6>
                    <small>
                        <p><strong>Category:</strong> ${complaint.category_name}</p>
                        <p><strong>Status:</strong> <span class="badge badge-${complaint.status}">${complaint.status}</span></p>
                        <p><strong>Votes:</strong> ${complaint.votes}</p>
                        <a href="citizen/view_complaint.php?id=${complaint.id}" class="btn btn-sm btn-primary mt-2">View Details</a>
                    </small>
                </div>
            `;
            
            marker.bindPopup(popupHtml);
            markers.push(marker);
        }
    });
    
    // Fit bounds if multiple markers
    if (markers.length > 1) {
        const group = new L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.1));
    }
}

/**
 * Get marker color based on status
 */
function getStatusMarkerColor(status) {
    switch(status) {
        case 'pending':
            return '#e74c3c'; // Red
        case 'in_progress':
            return '#f39c12'; // Orange
        case 'resolved':
            return '#27ae60'; // Green
        case 'rejected':
            return '#95a5a6'; // Gray
        default:
            return '#3498db'; // Blue
    }
}

/**
 * Filter complaints by category on map
 */
function filterComplaintsByCategory(complaints, categoryId) {
    if (!categoryId) {
        return complaints;
    }
    
    return complaints.filter(c => c.category_id == categoryId);
}

/**
 * Filter complaints by status on map
 */
function filterComplaintsByStatus(complaints, status) {
    if (!status) {
        return complaints;
    }
    
    return complaints.filter(c => c.status === status);
}

/**
 * Calculate distance between two coordinates
 */
function calculateDistance(lat1, lng1, lat2, lng2) {
    const R = 6371; // Earth's radius in km
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = 
        Math.sin(dLat/2) * Math.sin(dLat/2) +
        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLng/2) * Math.sin(dLng/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

/**
 * Get nearby complaints
 */
function getNearbyComplaints(complaints, lat, lng, radiusKm = 5) {
    return complaints.filter(complaint => {
        if (!complaint.location_lat || !complaint.location_lng) return false;
        const distance = calculateDistance(lat, lng, complaint.location_lat, complaint.location_lng);
        return distance <= radiusKm;
    });
}

/**
 * Create geofence (circle) on map
 */
function createGeofence(lat, lng, radiusKm = 5) {
    const circle = L.circle([lat, lng], {
        color: '#3498db',
        fillColor: '#3498db',
        fillOpacity: 0.1,
        radius: radiusKm * 1000, // Convert km to meters
        weight: 2,
        dashArray: '5, 5'
    }).addTo(map);
    
    return circle;
}

/**
 * Export window object
 */
window.CivicConnectMap = {
    initializeMap,
    addMarker,
    removeMarker,
    clearMarkers,
    setMapCenter,
    addHeatmapLayer,
    loadComplaintsOnMap,
    getStatusMarkerColor,
    filterComplaintsByCategory,
    filterComplaintsByStatus,
    calculateDistance,
    getNearbyComplaints,
    createGeofence
};
