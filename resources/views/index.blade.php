<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pakistan Flood Response - Help Network</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        /* Modern Hero Specific Styles */
        .hero-section {
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: var(--spacing-2xl) var(--spacing-lg);
            position: relative;
        }

        .hero-title {
            font-size: 4rem;
            margin-bottom: var(--spacing-lg);
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.1;
            /* Added text shadow for better legibility on white if needed */
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--text-secondary);
            max-width: 700px;
            margin-bottom: var(--spacing-xl);
            font-weight: 500;
            /* Increased weight for light mode */
        }

        .stat-card {
            background: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-md);
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: var(--spacing-xs);
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -2px;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 700;
        }

        .text-gradient-1 {
            background: linear-gradient(135deg, #059669 0%, #34D399 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-gradient-2 {
            background: linear-gradient(135deg, #7C3AED 0%, #3B82F6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-gradient-3 {
            background: linear-gradient(135deg, #D97706 0%, #F43F5E 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-section {
                min-height: auto;
                padding: var(--spacing-xl) 0;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar fade-in">
        <div class="navbar-brand">
            <span style="font-size: 1.8rem;">🌊</span>
            <span>FloodHelp<span style="color: var(--primary-green)">PK</span></span>
        </div>
        <div class="navbar-menu">
            <a href="/" class="active">Home</a>
            <a href="/register?role=volunteer">Volunteer</a>
            <a href="/login" class="btn btn-secondary" style="margin-left: 10px; padding: 8px 20px;">Login</a>
            <a href="/register" class="btn btn-primary" style="padding: 8px 20px;">Register</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <!-- Hero Section -->
        <main class="hero-section fade-in">
            <span class="badge badge-success mb-3 pulse">Flood Emergency Response</span>
            <h1 class="hero-title">Connecting Communities in<br>Times of Crisis</h1>
            <p class="hero-subtitle">
                A decentralized platform directly connecting flood-affected individuals with local volunteers.
                Report incidents, request immediate aid, or volunteer to save lives.
            </p>

            <div class="flex flex-wrap gap-2 flex-center">
                <a href="/register?role=volunteer" class="btn btn-primary">
                    <span>🤝 Join as Volunteer</span>
                </a>
                <a href="/login" class="btn btn-secondary">
                    <span>🔐 Login to System</span>
                </a>
                <a href="/login" class="btn btn-warning">
                    <span>⚠️ Admin Access</span>
                </a>
            </div>
        </main>

        <!-- Stats Section -->
        <div class="grid grid-3 mb-4">
            <div class="card stat-card fade-in delay-1">
                <div class="stat-number text-gradient-1" id="totalRequests">0</div>
                <div class="stat-label">Help Requests</div>
            </div>
            <div class="card stat-card fade-in delay-2">
                <div class="stat-number text-gradient-2" id="verifiedAreas">0</div>
                <div class="stat-label">Verified Areas</div>
            </div>
            <div class="card stat-card fade-in delay-3">
                <div class="stat-number text-gradient-3" id="activeVolunteers">0</div>
                <div class="stat-label">Active Volunteers</div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Animate numbers
        function animateValue(obj, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                obj.innerHTML = Math.floor(progress * (end - start) + start);
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        // Fetch and display statistics
        // Fetch and display statistics
        async function loadStats() {
            try {
                const response = await fetch('/api/requests/stats');
                const data = await response.json();

                if (data.success) {
                    animateValue(document.getElementById('totalRequests'), 0, data.stats.total_requests, 2000);
                    animateValue(document.getElementById('verifiedAreas'), 0, data.stats.verified_areas, 2000);
                    animateValue(document.getElementById('activeVolunteers'), 0, data.stats.active_volunteers, 2000);
                }
            } catch (error) {
                console.error('Error loading stats:', error);
                // Set to 0 if failed
                document.getElementById('totalRequests').innerText = '0';
                document.getElementById('verifiedAreas').innerText = '0';
                document.getElementById('activeVolunteers').innerText = '0';
            }
        }

        // Add scroll effect to navbar
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        window.addEventListener('DOMContentLoaded', loadStats);
    </script>
</body>

</html>
