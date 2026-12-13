<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pakistan Flood Response</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="css/global.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            text-align: center;
            padding: 30px 20px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            background: linear-gradient(135deg, #0A6E3E, #4ECDC4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: var(--text-secondary);
            margin-top: 10px;
        }

        .urgent-panel {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(255, 107, 53, 0.2));
            border: 2px solid var(--status-danger);
            padding: 20px;
            border-radius: var(--radius-lg);
            margin-bottom: 30px;
        }

        .urgent-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-buttons button {
            flex: 1;
            min-width: 80px;
            padding: 8px 12px;
            font-size: 0.9rem;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 10px;
        }

        .tab {
            padding: 10px 20px;
            background: var(--bg-card);
            border-radius: var(--radius-md) var(--radius-md) 0 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .tab.active {
            background: var(--primary-green);
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-brand">🌊 Pakistan Flood Response - Admin</div>
        <div class="navbar-menu">
            <span id="userName">Admin</span>
            <button onclick="logout()" class="btn btn-danger" style="padding: 8px 16px;">Logout</button>
        </div>
    </nav>

    <div class="container fade-in">
        <h1>Admin Dashboard</h1>
        <p style="color: var(--text-secondary); margin-bottom: 30px;">Manage and verify flood requests</p>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="card stat-card">
                <div class="stat-number" id="statTotal">0</div>
                <div class="stat-label">Total Requests</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" id="statPending">0</div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" id="statCompleted">0</div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" id="statCritical">0</div>
                <div class="stat-label">Critical</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" id="statZones">0</div>
                <div class="stat-label">Active Zones</div>
            </div>
        </div>

        <!-- Urgent Requests Panel -->
        <div class="urgent-panel pulse" id="urgentPanel" style="display: none;">
            <div class="urgent-title">
                <h2 style="color: var(--status-danger); margin: 0;">🚨 Critical Requests</h2>
            </div>
            <div id="urgentRequests"></div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <div class="tab active" onclick="switchTab('pending')">Pending</div>
            <div class="tab" onclick="switchTab('verified')">Verified</div>
            <div class="tab" onclick="switchTab('in_progress')">In Progress</div>
            <div class="tab" onclick="switchTab('completed')">Completed</div>
            <div class="tab" onclick="switchTab('rejected')">Rejected</div>
        </div>

        <!-- Requests List -->
        <div class="card">
            <h2 class="card-title" id="currentTabTitle">Pending Requests</h2>
            <div id="requestsList">
                <p class="text-center">Loading...</p>
            </div>
        </div>
    </div>

    <script>
        let currentTab = 'pending';
        let allRequests = [];

        // Check admin authentication
        async function checkAuth() {
            try {
                const response = await fetch('/api/auth/profile');
                const data = await response.json();

                if (!data.success || data.user.role !== 'admin') {
                    alert('Admin access required');
                    window.location.href = '/login';
                    return;
                }

                document.getElementById('userName').textContent = data.user.full_name;
            } catch (error) {
                window.location.href = '/login';
            }
        }

        // Load statistics
        async function loadStats() {
            try {
                const response = await fetch('/api/admin/stats');
                const data = await response.json();

                if (data.success) {
                    document.getElementById('statTotal').textContent = data.stats.total_requests;
                    document.getElementById('statPending').textContent = data.stats.pending_requests;
                    document.getElementById('statCompleted').textContent = data.stats.completed_helps;
                    document.getElementById('statCritical').textContent = data.stats.critical_requests;
                    document.getElementById('statZones').textContent = data.stats.active_zones;
                }
            } catch (error) {
                console.error('Failed to load stats');
            }
        }

        // Load all requests
        async function loadAllRequests() {
            try {
                const response = await fetch('/api/admin/all_requests');
                const data = await response.json();

                if (data.success) {
                    allRequests = data.requests;
                    displayRequests();
                    showUrgentRequests();
                }
            } catch (error) {
                console.error('Failed to load requests');
            }
        }

        // Display requests based on current tab
        function displayRequests() {
            const filtered = allRequests.filter(req => req.status === currentTab);
            const requestsList = document.getElementById('requestsList');

            if (filtered.length === 0) {
                requestsList.innerHTML = `<p class="text-center">No ${currentTab} requests.</p>`;
                return;
            }

            requestsList.innerHTML = filtered.map(req => `
                <div class="card" style="margin-bottom: 15px; border-left: 4px solid ${getStatusColor(req.status)};">
                    <div class="flex-between">
                        <div>
                            <h3>${req.area_name}</h3>
                            <p style="color: var(--text-secondary); font-size: 0.9rem;">
                                Requester: ${req.full_name} (${req.phone})
                            </p>
                        </div>
                        <div>
                            <span class="badge ${getUrgencyClass(req.urgency)}">${req.urgency.toUpperCase()}</span>
                        </div>
                    </div>
                    <div style="margin: 15px 0;">
                        <span class="badge badge-info">${req.need_type.toUpperCase()}</span>
                        <span class="badge ${getStatusClass(req.status)}">${req.status.toUpperCase().replace('_', ' ')}</span>
                    </div>
                    <p style="color: var(--text-secondary);">${req.description || 'No description'}</p>
                    <div class="flex-between" style="margin-top: 15px;">
                        <small style="color: var(--text-secondary);">
                            ${new Date(req.created_at).toLocaleDateString()}
                        </small>
                        ${req.status === 'pending' ? `
                        <div class="action-buttons">
                            <button onclick="verifyRequest(${req.id})" class="btn btn-success">✅ Verify</button>
                            <button onclick="rejectRequest(${req.id})" class="btn btn-danger">❌ Reject</button>
                            <button onclick="setUrgent(${req.id})" class="btn btn-warning">🚨 Urgent</button>
                            <button onclick="deleteRequest(${req.id})" class="btn btn-danger">🗑️ Delete</button>
                        </div>
                        ` : `
                        <button onclick="deleteRequest(${req.id})" class="btn btn-danger">Delete</button>
                        `}
                    </div>
                </div>
            `).join('');
        }

        // Show urgent requests panel
        function showUrgentRequests() {
            const urgent = allRequests.filter(req =>
                req.urgency === 'critical' && req.status !== 'completed' && req.status !== 'rejected'
            );

            const urgentPanel = document.getElementById('urgentPanel');
            const urgentRequests = document.getElementById('urgentRequests');

            if (urgent.length > 0) {
                urgentPanel.style.display = 'block';
                urgentRequests.innerHTML = urgent.map(req => `
                    <div style="background: rgba(0,0,0,0.3); padding: 15px; border-radius: var(--radius-md); margin-bottom: 10px;">
                        <strong>${req.area_name}</strong> - ${req.need_type.toUpperCase()} 
                        <span class="badge badge-danger">${req.status.toUpperCase()}</span>
                    </div>
                `).join('');
            } else {
                urgentPanel.style.display = 'none';
            }
        }

        // Switch tabs
        function switchTab(status) {
            currentTab = status;

            // Update tab active state
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');

            // Update title
            document.getElementById('currentTabTitle').textContent =
                status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ') + ' Requests';

            displayRequests();
        }

        // Admin actions
        async function verifyRequest(id) {
            if (!confirm('Verify this request?')) return;

            const formData = new FormData();
            formData.append('request_id', id);

            try {
                const response = await fetch('/api/admin/verify', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();
                if (data.success) {
                    alert('Request verified!');
                    refresh();
                }
            } catch (error) {
                alert('Action failed');
            }
        }

        async function rejectRequest(id) {
            if (!confirm('Reject this request?')) return;

            const formData = new FormData();
            formData.append('request_id', id);

            try {
                const response = await fetch('/api/admin/reject', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();
                if (data.success) {
                    alert('Request rejected');
                    refresh();
                }
            } catch (error) {
                alert('Action failed');
            }
        }

        async function setUrgent(id) {
            if (!confirm('Mark as CRITICAL urgency?')) return;

            const formData = new FormData();
            formData.append('request_id', id);

            try {
                const response = await fetch('/api/admin/set_urgent', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();
                if (data.success) {
                    alert('Marked as critical!');
                    refresh();
                }
            } catch (error) {
                alert('Action failed');
            }
        }

        async function deleteRequest(id) {
            if (!confirm('DELETE this request permanently?')) return;

            const formData = new FormData();
            formData.append('request_id', id);

            try {
                const response = await fetch('/api/admin/delete', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();
                if (data.success) {
                    alert('Request deleted');
                    refresh();
                }
            } catch (error) {
                alert('Action failed');
            }
        }

        function refresh() {
            loadStats();
            loadAllRequests();
        }

        // Helper functions
        function getStatusColor(status) {
            const colors = {
                'pending': '#F59E0B',
                'verified': '#10B981',
                'in_progress': '#3B82F6',
                'completed': '#6B7280',
                'rejected': '#EF4444'
            };
            return colors[status] || '#6B7280';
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

        async function logout() {
            await fetch('/api/auth/logout', { method: 'POST' });
            window.location.href = '/';
        }

        // Initialize - refresh every 30 seconds
        window.addEventListener('DOMContentLoaded', () => {
            checkAuth();
            refresh();
            setInterval(refresh, 30000);
        });
    </script>
</body>

</html>
