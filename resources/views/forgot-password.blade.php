<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Pakistan Flood Response</title>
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

        .token-display {
            background: var(--bg-card);
            padding: 15px;
            border-radius: var(--radius-md);
            margin: 20px 0;
            border-left: 4px solid var(--primary-green);
        }

        .token-code {
            font-family: monospace;
            font-size: 0.9rem;
            color: var(--accent-blue);
            word-break: break-all;
        }
    </style>
</head>

<body>
    <div class="auth-container fade-in">
        <div class="card auth-card">
            <h2 class="card-title text-center">Forgot Password</h2>
            <p class="text-center" style="color: var(--text-secondary); margin-bottom: 30px;">
                Enter your email or phone to receive a password reset token
            </p>

            <div id="alertBox"></div>

            <!-- Step 1: Request Reset Token -->
            <form id="forgotPasswordForm">
                <div class="input-group">
                    <label for="emailOrPhone">Email or Phone Number</label>
                    <input type="text" id="emailOrPhone" name="email_or_phone" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Reset Link</button>
            </form>

            <!-- Token Display (hidden initially) -->
            <div id="tokenDisplay" style="display: none;">
                <div class="token-display">
                    <p><strong>Your Reset Token:</strong></p>
                    <p class="token-code" id="resetToken"></p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 10px;">
                        Note: In production, this would be sent to your email. For testing, copy this token.
                    </p>
                </div>
                <button onclick="proceedToReset()" class="btn btn-primary" style="width: 100%;">
                    Proceed to Reset Password
                </button>
            </div>

            <div class="text-center mt-2">
                <a href="/login">← Back to Login</a>
            </div>
        </div>
    </div>

    <script>
        let generatedToken = '';

        // Handle forgot password form
        document.getElementById('forgotPasswordForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const alertBox = document.getElementById('alertBox');

            try {
                const response = await fetch('/api/auth/forgot-password', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alertBox.innerHTML = '<div class="alert alert-success">Reset token generated successfully!</div>';

                    // Show token
                    generatedToken = data.token;
                    document.getElementById('resetToken').textContent = data.token;
                    document.getElementById('tokenDisplay').style.display = 'block';

                    // Hide form
                    this.style.display = 'none';
                } else {
                    alertBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                    // In a real app, email would be sent. For this demo simulation:
                    alertBox.innerHTML = '<div class="alert alert-success">Reset link sent to email! (Demo: Redirecting...)</div>';
                    setTimeout(() => {
                        window.location.href = `/reset-password?token=${data.token}`;
                    }, 2000);
                }
            } catch (error) {
                alertBox.innerHTML = '<div class="alert alert-danger">Request failed. Please try again.</div>';
            }
        });

        // Proceed to reset password page
        function proceedToReset() {
            window.location.href = `/reset-password?token=${generatedToken}`;
        }
    </script>
</body>

</html>
