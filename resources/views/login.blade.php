<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pakistan Flood Response</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        .auth-links {
            text-align: center;
            margin-top: 20px;
        }

        .auth-links a {
            display: block;
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <div class="auth-container fade-in">
        <div class="card auth-card">
            <h2 class="card-title text-center">Welcome Back</h2>
            <p class="text-center" style="color: var(--text-secondary); margin-bottom: 30px;">
                Login to your Pakistan Flood Response account
            </p>

            <div id="alertBox"></div>

            <form id="loginForm">
                <!-- Email or Phone -->
                <div class="input-group">
                    <label for="emailOrPhone">Email or Phone Number</label>
                    <input type="text" id="emailOrPhone" name="email_or_phone" required>
                </div>

                <!-- Password -->
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>

            <div class="auth-links">
                <a href="/forgot-password">Forgot Password? 🔁</a>
                <p>Don't have an account? <a href="/register">Register here</a></p>
            </div>
        </div>
    </div>

    <script>
        // Handle form submission
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const alertBox = document.getElementById('alertBox');

            try {
                const response = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alertBox.innerHTML = '<div class="alert alert-success">Login successful! Redirecting...</div>';

                    // Redirect based on role
                    setTimeout(() => {
                        if (data.role === 'admin') {
                            window.location.href = '/admin-dashboard';
                        } else if (data.role === 'volunteer') {
                            window.location.href = '/volunteer-dashboard';
                        } else {
                            window.location.href = '/dashboard';
                        }
                    }, 1000);
                } else {
                    alertBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            } catch (error) {
                alertBox.innerHTML = '<div class="alert alert-danger">Login failed. Please try again.</div>';
            }
        });
    </script>
</body>

</html>
