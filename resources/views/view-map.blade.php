<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flood Map - Pakistan Flood Response</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .map-container {
            display: grid;
            grid-template-columns: 70% 30%;
            gap: 20px;
            margin: 20px;
            height: calc(100vh - 120px);
        }

        #map {
            height: 100%;
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        .sidebar {
            overflow-y: auto;
        }

        .request-card {
            margin-bottom: 15px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .request-card:hover {
            transform: scale(1.02);
        }

        .request-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .request-title {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .request-meta {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .map-container {
                grid-template-columns: 1fr;
                height: auto;
            }

            #map {
                height: 400px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-brand">🌊 Pakistan Flood Response</div>
        <div class="navbar-menu">
            <a href="/">Home</a>
            <a href="/login">Login</a>
        </div>
    </nav>

    <div class="map-container fade-in">
        <!-- Map Section -->
        <div id="map"></div>

        <!-- Sidebar with Requests List -->
        <div class="sidebar">
            <div class="card" style="margin-bottom: 20px;">
                <h2 class="card-title">Verified Requests</h2>
                <p style="color: var(--text-secondary); font-size: 0.9rem;">
                    Click on any request to view its location on the map
                </p>
            </div>

            <div id="requestsList">
                <p class="text-center">Loading requests...</p>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize map
        const map = L.map('map').setView([30.3753, 69.3451], 6);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(map);

        // Restrict to Pakistan
        const pakistanBounds = L.latLngBounds(
            L.latLng(23.5, 60.5),
            L.latLng(37.5, 77.5)
        );
        map.setMaxBounds(pakistanBounds);

        // Store markers
        const markers = {};

        // Get marker color based on urgency
        function getMarkerIcon(urgency) {
            const colors = {
                'normal': 'green',
                'high': 'orange',
                'critical': 'red'
            };

            const color = colors[urgency] || 'blue';

            return L.divIcon({
                className: 'custom-marker',
                html: `<div style="
                    width: 30px;
                    height: 30px;
                    background: ${color};
                    border: 3px solid white;
                    border-radius: 50%;
                    box-shadow: 0 2px 5px rgba(0,0,0,0.3);
                "></div>`,
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });
        }

        // Load all verified requests
        async function loadRequests() {
            try {
                const response = await fetch('/api/requests/all');
                const data = await response.json();

                const requestsList = document.getElementById('requestsList');

                if (data.success && data.requests.length > 0) {
                    // Clear existing
                    requestsList.innerHTML = '';

                    data.requests.forEach(req => {
                        // Add marker to map
                        const marker = L.marker([req.latitude, req.longitude], {
                            icon: getMarkerIcon(req.urgency)
                        }).addTo(map);

                        marker.bindPopup(`
                            <strong>${req.area_name}</strong><br>
                            Need: ${req.need_type.toUpperCase()}<br>
                            Urgency: ${req.urgency.toUpperCase()}<br>
                            Status: ${req.status.toUpperCase()}<br>
                            ${req.description ? req.description : ''}
                        `);

                        markers[req.id] = marker;

                        // Add to sidebar
                        const card = document.createElement('div');
                        card.className = 'card request-card';
                        card.onclick = () => {
                            map.setView([req.latitude, req.longitude], 12);
                            marker.openPopup();
                        };

                        card.innerHTML = `
                            <div class="request-card-header">
                                <div class="request-title">${req.area_name}</div>
                                <span class="badge ${getUrgencyClass(req.urgency)}">${req.urgency.toUpperCase()}</span>
                            </div>
                            <div>
                                <span class="badge badge-info">${req.need_type.toUpperCase()}</span>
                                <span class="badge ${getStatusClass(req.status)}">${req.status.replace('_', ' ').toUpperCase()}</span>
                            </div>
                            <div class="request-meta">
                                ${new Date(req.created_at).toLocaleDateString()}
                            </div>
                        `;

                        requestsList.appendChild(card);
                    });
                } else {
                    requestsList.innerHTML = '<p class="text-center">No verified requests found.</p>';
                }
            } catch (error) {
                document.getElementById('requestsList').innerHTML = '<p class="text-center">Failed to load requests.</p>';
            }
        }

        function getUrgencyClass(urgency) {
            const classes = {
                'normal': 'badge-success',
                'high': 'badge-warning',
                'critical': 'badge-danger'
            };
            return classes[urgency] || 'badge-secondary';
        }

        function getStatusClass(status) {
            const classes = {
                'pending': 'badge-warning',
                'verified': 'badge-success',
                'in_progress': 'badge-info',
                'completed': 'badge-secondary',
                'rejected': 'badge-danger'
            };
            return classes[status] || 'badge-secondary';
        }

        // Initialize
        window.addEventListener('DOMContentLoaded', loadRequests);
    </script>
</body>

</html>
