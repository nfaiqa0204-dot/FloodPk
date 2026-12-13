<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Pakistan Flood Response</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="css/global.css">
    <style>
        .dashboard-header {
            background: var(--bg-glass);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: var(--radius-lg);
            margin-bottom: 30px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .dashboard-card {
            cursor: pointer;
            text-align: center;
            padding: 40px 20px;
        }

        .dashboard-card-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .dashboard-card-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .requests-table-wrapper {
            overflow-x: auto;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-brand">🌊 Pakistan Flood Response</div>
        <div class="navbar-menu">
            <span id="userName">Loading...</span>
            <button onclick="logout()" class="btn btn-danger" style="padding: 8px 16px;">Logout</button>
        </div>
    </nav>

    <div class="container fade-in">
        <div class="dashboard-header flex-between">
            <div>
                <h1>User Dashboard</h1>
                <p style="color: var(--text-secondary);">Welcome back! Manage your flood requests and profile.</p>
            </div>
        </div>

        <!-- Dashboard Action Cards -->
        <div class="dashboard-grid">
            <div class="card dashboard-card" onclick="window.location.href='/report-flood'">
                <div class="dashboard-card-icon">📍</div>
                <div class="dashboard-card-title">Report Flood / Request Help</div>
            </div>
            <div class="card dashboard-card" onclick="window.location.href='/edit-profile'">
                <div class="dashboard-card-icon">✏️</div>
                <div class="dashboard-card-title">Edit Profile</div>
            </div>
            <div class="card dashboard-card" onclick="window.location.href='/view-map'">
                <div class="dashboard-card-icon">🗺️</div>
                <div class="dashboard-card-title">View Map</div>
            </div>
        </div>

        <!-- My Requests Section -->
        <div class="card">
            <h2 class="card-title">My Requests</h2>
            <div id="alertBox"></div>
            <div class="requests-table-wrapper">
                <table id="requestsTable">
                    <thead>
                        <tr>
                            <th>Area</th>
                            <th>Need Type</th>
                            <th>Urgency</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="requestsBody">
                        <tr>
                            <td colspan="5" class="text-center">Loading requests...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Check if user is logged in
        async function checkAuth() {
            try {
                const response = await fetch('/api/auth/profile');
                const data = await response.json();

                if (!data.success) {
                    window.location.href = '/login';
                    return;
                }

                document.getElementById('userName').textContent = data.user.full_name;
            } catch (error) {
                window.location.href = '/login';
            }
        }

        // Load user's requests
        async function loadRequests() {
            try {
                const response = await fetch('/api/requests/my-requests');
                const data = await response.json();

                const tbody = document.getElementById('requestsBody');

                if (data.success && data.requests.length > 0) {
                    tbody.innerHTML = data.requests.map(req => `
                        <tr>
                            <td>${req.area_name}</td>
                            <td><span class="badge badge-info">${req.need_type.toUpperCase()}</span></td>
                            <td><span class="badge ${getUrgencyClass(req.urgency)}">${req.urgency.toUpperCase()}</span></td>
                            <td><span class="badge ${getStatusClass(req.status)}">${req.status.toUpperCase().replace('_', ' ')}</span></td>
                            <td>${new Date(req.created_at).toLocaleDateString()}</td>
                            <td>
                                ${['verified', 'in_progress'].includes(req.status) ? `
                                    <button onclick="markComplete(${req.id})" class="btn btn-success" style="padding: 6px 12px; font-size: 0.85rem;">
                                        ✅ Mark Complete
                                    </button>
                                ` : '-'}
                            </td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center">No requests found. <a href="/report-flood">Create your first request</a></td></tr>';
                }
            } catch (error) {
                document.getElementById('requestsBody').innerHTML = '<tr><td colspan="5" class="text-center">Failed to load requests</td></tr>';
            }
        }

        // Helper functions for status badges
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

        // Mark request as completed
        async function markComplete(requestId) {
            if (!confirm('Mark this request as completed? This confirms that you have received the help.')) return;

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
                    alert('Request marked as completed! Thank you for confirming. ✅');
                    loadRequests(); // Reload the list
                } else {
                    alert('Failed to update status: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Failed to mark as complete:', error);
                alert('Network request failed');
            }
        }

        // Logout function
        async function logout() {
            const response = await fetch('/api/auth/logout', { method: 'POST' });
            window.location.href = '/';
        }

        // Initialize page
        window.addEventListener('DOMContentLoaded', () => {
            checkAuth();
            loadRequests();
        });
    </script>
</body>

</html>
