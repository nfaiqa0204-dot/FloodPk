<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Pakistan Flood Response</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="css/global.css">
    <style>
        .profile-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }

        .section-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin: 40px 0;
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

    <div class="profile-container fade-in">
        <div class="card">
            <h2 class="card-title">Edit Profile</h2>

            <div id="alertBox"></div>

            <!-- Personal Info Section -->
            <form id="profileForm">
                <h3 style="margin-bottom: 20px;">Personal Information</h3>

                <div class="input-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="full_name" required>
                </div>

                <div class="input-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>

                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>

            <div class="section-divider"></div>

            <!-- Change Password Section -->
            <form id="passwordForm">
                <h3 style="margin-bottom: 20px;">Change Password</h3>

                <div class="input-group">
                    <label for="oldPassword">Old Password</label>
                    <input type="password" id="oldPassword" name="old_password" required>
                </div>

                <div class="input-group">
                    <label for="newPassword">New Password (min 6 characters)</label>
                    <input type="password" id="newPassword" name="new_password" required>
                </div>

                <div class="input-group">
                    <label for="confirmPassword">Confirm New Password</label>
                    <input type="password" id="confirmPassword" name="confirm_password" required>
                </div>

                <button type="submit" class="btn btn-warning">Update Password</button>
            </form>
        </div>
    </div>

    <script>
        // Load current profile data
        async function loadProfile() {
            try {
                const response = await fetch('/api/auth/profile');
                const data = await response.json();

                if (data.success) {
                    document.getElementById('fullName').value = data.user.full_name;
                    document.getElementById('phone').value = data.user.phone;
                    document.getElementById('email').value = data.user.email;
                } else {
                    window.location.href = '/login';
                }
            } catch (error) {
                window.location.href = '/login';
            }
        }

        // Handle profile update
        document.getElementById('profileForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const alertBox = document.getElementById('alertBox');

            try {
                const response = await fetch('/api/auth/update-profile', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alertBox.innerHTML = '<div class="alert alert-success">Profile updated successfully!</div>';
                } else {
                    alertBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            } catch (error) {
                alertBox.innerHTML = '<div class="alert alert-danger">Update failed. Please try again.</div>';
            }
        });

        // Handle password change
        document.getElementById('passwordForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const alertBox = document.getElementById('alertBox');

            // Validate passwords match
            if (newPassword !== confirmPassword) {
                alertBox.innerHTML = '<div class="alert alert-danger">New passwords do not match!</div>';
                return;
            }

            if (newPassword.length < 6) {
                alertBox.innerHTML = '<div class="alert alert-danger">Password must be at least 6 characters!</div>';
                return;
            }

            const formData = new FormData(this);

            try {
                const response = await fetch('/api/auth/change-password', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alertBox.innerHTML = '<div class="alert alert-success">Password changed successfully!</div>';
                    this.reset();
                } else {
                    alertBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            } catch (error) {
                alertBox.innerHTML = '<div class="alert alert-danger">Password change failed. Please try again.</div>';
            }
        });

        // Initialize
        window.addEventListener('DOMContentLoaded', loadProfile);
    </script>
</body>

</html>
