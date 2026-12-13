<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Dashboard - Pakistan Flood Response</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="css/global.css">
    <style>
        .filter-panel {
            background: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.05);
            padding: 24px;
            border-radius: var(--radius-lg);
            margin-bottom: 30px;
            box-shadow: var(--shadow-md);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .requests-grid {
            display: grid;
            gap: 20px;
        }

        .request-detail-card {
            background: #FFFFFF;
            border-left: 4px solid var(--primary-green);
        }

        .contact-hidden {
            background: var(--bg-dark);
            padding: 15px;
            border-radius: var(--radius-md);
            text-align: center;
            font-style: italic;
            color: var(--text-secondary);
            border: 1px dashed rgba(0, 0, 0, 0.1);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            text-align: center;
            background: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 5px;
            font-family: 'Space Grotesk', sans-serif;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card {
            text-align: center;
            background: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.05);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .stat-card.active {
            border: 2px solid var(--primary-green);
            background: rgba(16, 185, 129, 0.05);
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <span style="font-size: 1.5rem;">🌊</span>
            <span>FloodHelp<span style="color: var(--primary-green)">PK</span></span>
        </div>
        <div class="navbar-menu">
            <span id="userName" style="color: var(--text-primary); font-weight: 600;">Loading...</span>
            <a href="/edit-profile">Edit Profile</a>
            <button onclick="logout()" class="btn btn-danger" style="padding: 8px 16px;">Logout</button>
        </div>
    </nav>

    <div class="container fade-in">
        <div class="flex-between mb-2">
            <h1>Volunteer Dashboard</h1>
            <div style="display: flex; align-items: center; gap: 10px;">
                <button onclick="window.location.href='/view-map'" class="btn" style="background: white; border: 1px solid #ddd; display: flex; align-items: center; gap: 5px;">
                    🗺️ View Map
                </button>
                <span class="badge badge-success">Active Volunteer</span>
            </div>
        </div>
        <p style="color: var(--text-secondary); margin-bottom: 30px; font-size: 1.1rem;">
            Help those in need by responding to verified requests. Thank you for your service.
        </p>

        <div class="stats-grid">
            <div class="card stat-card active" onclick="switchView('available')" id="card-available">
                <div class="stat-number" id="totalAvailable">0</div>
                <div style="color: var(--text-secondary); font-weight: 500;">Available Requests</div>
            </div>
            <div class="card stat-card" onclick="switchView('active')" id="card-active">
                <div class="stat-number"
                    style="background: var(--gradient-accent); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;"
                    id="myActive">0</div>
                <div style="color: var(--text-secondary); font-weight: 500;">Your Active Helps</div>
            </div>
            <div class="card stat-card" onclick="switchView('completed')" id="card-completed">
                <div class="stat-number"
                    style="background: var(--gradient-warm); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;"
                    id="myCompleted">0</div>
                <div style="color: var(--text-secondary); font-weight: 500;">Completed Helps</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-panel">
            <h3 style="margin-bottom: 20px; color: var(--text-primary);">Filter Requests</h3>
            <div class="filter-grid">
                <div class="input-group" style="margin-bottom: 0;">
                    <label for="filterNeed">Need Type</label>
                    <select id="filterNeed">
                        <option value="">All Types</option>
                        <option value="food">Food</option>
                        <option value="shelter">Shelter</option>
                        <option value="medicine">Medicine</option>
                        <option value="rescue">Rescue</option>
                    </select>
                </div>
                <div class="input-group" style="margin-bottom: 0;">
                    <label for="filterUrgency">Urgency</label>
                    <select id="filterUrgency">
                        <option value="">All Levels</option>
                        <option value="critical">Critical</option>
                        <option value="high">High</option>
                        <option value="normal">Normal</option>
                    </select>
                </div>
                <div style="display: flex; align-items: flex-end;">
                    <button onclick="loadRequests()" class="btn btn-primary" style="width: 100%;">
                        Apply Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Requests List -->
        <div id="requestsList" class="requests-grid">
            <p class="text-center">Loading requests...</p>
        </div>
    </div>

    <script>
        let currentUser = null;
        let currentView = 'available'; // available, active, completed

        // Check authentication
        async function checkAuth() {
            try {
                const response = await fetch('/api/auth/profile');
                const data = await response.json();

                if (!data.success || data.user.role !== 'volunteer') {
                    window.location.href = '/login';
                    return;
                }

                currentUser = data.user;
                document.getElementById('userName').textContent = data.user.full_name;
                loadDashboardStats(); // Load stats on auth success
                loadRequests();       // Load requests after we have the user
            } catch (error) {
                window.location.href = '/login';
            }
        }

        // Switch View
        function switchView(view) {
            currentView = view;
            
            // Update UI
            document.querySelectorAll('.stat-card').forEach(el => el.classList.remove('active'));
            document.getElementById(`card-${view}`).classList.add('active');

            loadRequests();
        }

        // Load dashboard stats
        async function loadDashboardStats() {
            try {
                const response = await fetch('/api/requests/volunteer-stats');
                const data = await response.json();

                if (data.success) {
                    // Animate the numbers
                    document.getElementById('totalAvailable').textContent = data.stats.available_requests;
                    document.getElementById('myActive').textContent = data.stats.active_helps;
                    document.getElementById('myCompleted').textContent = data.stats.completed_helps;
                }
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        // Load requests
        async function loadRequests() {
            if (!currentUser) return;

            const filterNeed = document.getElementById('filterNeed').value;
            const filterUrgency = document.getElementById('filterUrgency').value;
            const requestsList = document.getElementById('requestsList');
            requestsList.innerHTML = '<p class="text-center">Loading...</p>';

            try {
                let url = '/api/requests/all';
                if (currentView === 'completed') {
                    url = '/api/requests/volunteer-history';
                }

                const response = await fetch(url);
                const data = await response.json();

                if (data.success && data.requests.length > 0) {
                    // Filter requests
                    let filtered = data.requests;

                    // FILTER BY VIEW MODE
                    if (currentView === 'available') {
                        // Show verified only (not in progress)
                        filtered = filtered.filter(req => req.status === 'verified');
                    } else if (currentView === 'active') {
                        // Show in_progress AND assigned to me
                        filtered = filtered.filter(req => req.status === 'in_progress' && req.volunteer_id === currentUser.id);
                    } else if (currentView === 'completed') {
                        // API returns completed history for me
                    }

                    if (filterNeed) {
                        filtered = filtered.filter(req => req.need_type === filterNeed);
                    }

                    if (filterUrgency) {
                        filtered = filtered.filter(req => req.urgency === filterUrgency);
                    }

                    if (filtered.length === 0) {
                        requestsList.innerHTML = '<div class="text-center" style="padding: 40px; color: var(--text-muted);">No requests match your criteria.</div>';
                        return;
                    }

                    requestsList.innerHTML = filtered.map(req => `
                        <div class="card request-detail-card" style="animation: fadeIn 0.5s ease; border-left-color: ${getStatusColor(req.status)}">
                            <div class="flex-between">
                                <h3 style="margin-bottom: 0;">${req.area_name}</h3>
                                <span class="badge ${getUrgencyClass(req.urgency)}">${req.urgency.toUpperCase()}</span>
                            </div>
                            <div style="margin: 15px 0;">
                                <span class="badge badge-info">${req.need_type.toUpperCase()}</span>
                                <span class="badge ${getStatusClass(req.status)}">${req.status.toUpperCase().replace('_', ' ')}</span>
                            </div>
                            <p style="color: var(--text-secondary); margin: 10px 0; line-height: 1.6;">
                                ${req.description || 'No detailed description provided.'}
                            </p>
                            <div class="flex-between" style="margin-top: 20px; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 15px;">
                                <small style="color: var(--text-muted); display: flex; align-items: center; gap: 5px;">
                                    📅 Posted: ${new Date(req.created_at).toLocaleDateString()}
                                </small>
                                
                                <div>
                                    ${req.status === 'verified' ? `
                                        <button onclick="helpNow(${req.id}, '${req.full_name}', '${req.phone}')" class="btn btn-primary btn-sm">
                                            🤝 Help Now
                                        </button>
                                    ` : ''}
                                    
                                    ${req.status === 'in_progress' && req.volunteer_id == currentUser.id ? `
                                        <button onclick="markComplete(${req.id})" class="btn btn-success btn-sm">
                                            ✅ Mark Complete
                                        </button>
                                    ` : ''}

                                    ${req.status === 'completed' ? `
                                        <span class="text-success">Completed ✅</span>
                                    ` : ''}
                                </div>
                            </div>
                            
                            <div id="contact-${req.id}" class="contact-hidden" style="${(req.status === 'in_progress' && req.volunteer_id === currentUser.id) ? 'display: block;' : 'display: none;'} margin-top: 15px;">
                                <h4 style="margin-bottom: 10px; font-size: 1rem;">Contact Details</h4>
                                <p><strong>Name:</strong> ${req.full_name}</p>
                                <p><strong>Phone:</strong> <a href="tel:${req.phone}" style="color: var(--accent-teal);">${req.phone}</a></p>
                            </div>
                        </div>
                    `).join('');

                } else {
                    requestsList.innerHTML = '<div class="text-center" style="padding: 40px; color: var(--text-muted);">No requests found.</div>';
                }
            } catch (error) {
                console.error('Error loading requests:', error);
                document.getElementById('requestsList').innerHTML = '<p class="text-center text-danger">Failed to load requests.</p>';
            }
        }

        // Show contact details and mark as in progress
        async function helpNow(requestId, name, phone) {
            const contactDiv = document.getElementById(`contact-${requestId}`);
            if (contactDiv) contactDiv.style.display = 'block';

            // Update status to in_progress
            const formData = new FormData();
            formData.append('request_id', requestId);
            formData.append('status', 'in_progress');

            try {
                await fetch('/api/requests/update-status', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                // Reload stats and list
                loadDashboardStats();
                setTimeout(() => {
                    loadRequests();
                }, 100);
            } catch (error) {
                console.error('Failed to update status');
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
                'verified': 'badge-success',
                'in_progress': 'badge-info',
                'completed': 'badge-secondary'
            };
            return classes[status] || 'badge-secondary';
        }

        // Mark request as completed
        async function markComplete(requestId) {
            if (!confirm('Mark this request as completed?')) return;

            const formData = new FormData();
            formData.append('request_id', requestId);
            formData.append('status', 'completed');

            try {
                const response = await fetch('/api/requests/update-status', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error('Server returned non-JSON:', text);
                    alert('Server Error: ' + (text.substring(0, 100) + '...'));
                    return;
                }

                if (data.success) {
                    alert('Request marked as completed! ✅');
                    loadDashboardStats(); // Update stats
                    loadRequests(); // Reload the list
                } else {
                    alert('Failed: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Failed to mark as complete:', error);
                alert('Network request failed');
            }
        }

        async function logout() {
            await fetch('/api/auth/logout', { method: 'POST' });
            window.location.href = '/';
        }

        function getStatusColor(status) {
            const colors = {
                'verified': 'var(--primary-green)',
                'in_progress': 'var(--accent-teal)',
                'completed': '#6B7280'
            };
            return colors[status] || '#ccc';
        }

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            checkAuth();
            // loadRequests call moved to checkAuth to ensure we have currentUser
        });
    </script>
</body>

</html>
