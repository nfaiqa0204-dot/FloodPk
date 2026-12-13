<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Pakistan Flood Response</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .auth-card {
            max-width: 450px;
            width: 100%;
        }
    </style>
</head>

<body>
    <div class="auth-container fade-in">
        <div class="card auth-card">
            <h2 class="card-title text-center">Reset Your Password</h2>
            <p class="text-center" style="color: var(--text-secondary); margin-bottom: 30px;">
                Enter your new password
            </p>

            <div id="alertBox"></div>

            <form id="resetPasswordForm">
                <!-- Hidden token field -->
                <input type="hidden" id="token" name="token">

                <!-- New Password -->
                <div class="input-group">
                    <label for="newPassword">New Password (min 6 characters)</label>
                    <input type="password" id="newPassword" name="new_password" required>
                </div>

                <!-- Confirm New Password -->
                <div class="input-group">
                    <label for="confirmPassword">Confirm New Password</label>
                    <input type="password" id="confirmPassword" name="confirm_password" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Reset Password</button>
            </form>

            <div class="text-center mt-2">
                <a href="/login">← Back to Login</a>
            </div>
        </div>
    </div>

    <script>
        // Get token from URL
        const urlParams = new URLSearchParams(window.location.search);
        const token = urlParams.get('token');

        if (!token) {
            document.getElementById('alertBox').innerHTML =
                '<div class="alert alert-danger">Invalid reset link. Please request a new one.</div>';
            document.getElementById('resetPasswordForm').style.display = 'none';
        } else {
            document.getElementById('token').value = token;
        }

        // Handle form submission
        document.getElementById('resetPasswordForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const alertBox = document.getElementById('alertBox');

            // Validate passwords match
            if (newPassword !== confirmPassword) {
                alertBox.innerHTML = '<div class="alert alert-danger">Passwords do not match!</div>';
                return;
            }

            if (newPassword.length < 6) {
                alertBox.innerHTML = '<div class="alert alert-danger">Password must be at least 6 characters!</div>';
                return;
            }

            const formData = new FormData(this);

            try {
                const response = await fetch('/api/auth/reset-password', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alertBox.innerHTML = '<div class="alert alert-success">Password reset successful! Redirecting to login...</div>';
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 2000);
                } else {
                    alertBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            } catch (error) {
                alertBox.innerHTML = '<div class="alert alert-danger">Reset failed. Please try again.</div>';
            }
        });
    </script>
</body>

</html>
