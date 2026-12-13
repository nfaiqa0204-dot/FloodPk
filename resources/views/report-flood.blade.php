<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Flood - Pakistan Flood Response</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="css/global.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .report-container {
            display: grid;
            grid-template-columns: 60% 40%;
            gap: 20px;
            margin: 20px;
            height: calc(100vh - 120px);
        }

        #map {
            height: 100%;
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        .form-container {
            overflow-y: auto;
            padding-right: 10px;
        }

        .urgency-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .urgency-option {
            padding: 15px;
            background: var(--bg-card);
            border: 2px solid transparent;
            border-radius: var(--radius-md);
            cursor: pointer;
            text-align: center;
            transition: all 0.3s ease;
        }

        .urgency-option:hover {
            border-color: var(--primary-green);
        }

        .urgency-option.active {
            border-color: var(--primary-green);
            background: linear-gradient(135deg, rgba(10, 110, 62, 0.2), rgba(78, 205, 196, 0.2));
        }

        .location-info {
            background: var(--bg-card);
            padding: 15px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .report-container {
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
            <a href="/dashboard">← Back to Dashboard</a>
        </div>
    </nav>

    <div class="report-container fade-in">
        <!-- Map Section -->
        <div>
            <div class="card" style="padding: 15px; margin-bottom: 10px;">
                <h3>📍 Select Location on Map</h3>
                <p style="color: var(--text-secondary); font-size: 0.9rem;">Click anywhere on the map to mark the
                    affected area</p>
            </div>
            <div id="map"></div>
        </div>

        <!-- Form Section -->
        <div class="form-container">
            <div class="card">
                <h2 class="card-title">Request Help</h2>

                <div id="alertBox"></div>

                <form id="requestForm">
                    <!-- Location Info Display -->
                    <div class="location-info">
                        <strong>Selected Location:</strong><br>
                        Latitude: <span id="displayLat">Not selected</span><br>
                        Longitude: <span id="displayLng">Not selected</span>
                    </div>

                    <!-- Hidden fields for coordinates -->
                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">

                    <!-- Area Name -->
                    <div class="input-group">
                        <label for="areaName">Area Name *</label>
                        <input type="text" id="areaName" name="area_name" placeholder="e.g., Karachi, Sindh" required>
                    </div>

                    <!-- Need Type -->
                    <div class="input-group">
                        <label for="needType">Need Type *</label>
                        <select id="needType" name="need_type" required>
                            <option value="">-- Select Need --</option>
                            <option value="food">🍞 Food</option>
                            <option value="shelter">🏠 Shelter</option>
                            <option value="medicine">💊 Medicine</option>
                            <option value="rescue">🚨 Rescue</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="input-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"
                            placeholder="Provide details about your situation..." rows="4"></textarea>
                    </div>

                    <!-- Urgency Level -->
                    <div class="input-group">
                        <label>Urgency Level *</label>
                        <div class="urgency-options">
                            <div class="urgency-option active" data-urgency="normal">
                                <div style="font-size: 1.5rem;">⚪</div>
                                <div>Normal</div>
                            </div>
                            <div class="urgency-option" data-urgency="high">
                                <div style="font-size: 1.5rem;">🟡</div>
                                <div>High</div>
                            </div>
                            <div class="urgency-option" data-urgency="critical">
                                <div style="font-size: 1.5rem;">🔴</div>
                                <div>Critical</div>
                            </div>
                        </div>
                        <input type="hidden" id="urgency" name="urgency" value="normal">
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
                        Submit Request
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize map centered on Pakistan
        const map = L.map('map').setView([30.3753, 69.3451], 6);

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(map);

        // Restrict map bounds to Pakistan
        const pakistanBounds = L.latLngBounds(
            L.latLng(23.5, 60.5), // Southwest
            L.latLng(37.5, 77.5)  // Northeast
        );
        map.setMaxBounds(pakistanBounds);

        // Marker for selected location
        let marker = null;

        // Handle map click
        map.on('click', function (e) {
            const lat = e.latlng.lat.toFixed(6);
            const lng = e.latlng.lng.toFixed(6);

            // Update hidden fields
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            // Update display
            document.getElementById('displayLat').textContent = lat;
            document.getElementById('displayLng').textContent = lng;

            // Remove old marker if exists
            if (marker) {
                map.removeLayer(marker);
            }

            // Add new marker
            marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup('Selected Location').openPopup();
        });

        // Handle urgency selection
        const urgencyOptions = document.querySelectorAll('.urgency-option');
        const urgencyInput = document.getElementById('urgency');

        urgencyOptions.forEach(option => {
            option.addEventListener('click', function () {
                urgencyOptions.forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                urgencyInput.value = this.getAttribute('data-urgency');
            });
        });

        // Handle form submission
        document.getElementById('requestForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const latitude = document.getElementById('latitude').value;
            const longitude = document.getElementById('longitude').value;
            const alertBox = document.getElementById('alertBox');

            // Validate location is selected
            if (!latitude || !longitude) {
                alertBox.innerHTML = '<div class="alert alert-danger">Please select a location on the map!</div>';
                return;
            }

            const formData = new FormData(this);

            try {
                const response = await fetch('/api/requests/create', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alertBox.innerHTML = '<div class="alert alert-success">Request submitted successfully! Redirecting...</div>';
                    setTimeout(() => {
                        window.location.href = '/dashboard';
                    }, 1500);
                } else {
                    alertBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            } catch (error) {
                alertBox.innerHTML = '<div class="alert alert-danger">Submission failed. Please try again.</div>';
            }
        });
    </script>
</body>

</html>
